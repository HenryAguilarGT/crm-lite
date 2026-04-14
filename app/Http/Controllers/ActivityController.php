<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityFile;
use App\Models\Contact;
use App\Models\Lead;
use App\Models\User;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
{
    private function userIsAdmin()
    {
        return auth()->user()->isAdmin();
    }

    public function index(Request $request)
    {
        $activities = Activity::with(['contact', 'lead', 'user'])
            ->when(! $this->userIsAdmin(), function ($q) {
                $q->where('user_id', auth()->id());
            })
            ->when($request->search, function ($q) use ($request) {
                $q->where('subject', 'like', "%{$request->search}%");
            })
            ->when($request->type, fn ($q, $v) => $q->where('type', $v))
            ->when($request->is_completed !== '' && $request->is_completed !== null, fn ($q, $v) => $q->where('is_completed', $v == '1'))
            ->orderBy('scheduled_at', 'asc')
            ->paginate(10);

        return view('activities.index', compact('activities'));
    }

    public function create(Request $request)
    {
        $contacts = Contact::with('company')
            ->when(! $this->userIsAdmin(), fn ($q) => $q->where('assigned_user_id', auth()->id()))
            ->orderBy('first_name')->get();
        $leads = Lead::with('contact')
            ->when(! $this->userIsAdmin(), fn ($q) => $q->where('assigned_user_id', auth()->id()))
            ->orderBy('title')->get();
        $users = User::where('is_active', true)->orderBy('name')->get();
        $driveService = new GoogleDriveService;

        return view('activities.create', compact('contacts', 'leads', 'users', 'driveService'))
            ->with('contact_id', $request->contact_id)
            ->with('lead_id', $request->lead_id);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:llamada,email,reunion,tarea,nota',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'scheduled_at' => 'nullable|date',
            'contact_id' => 'nullable|exists:contacts,id',
            'lead_id' => 'nullable|exists:leads,id',
        ]);

        $data['is_completed'] = false;

        if ($this->userIsAdmin() && $request->user_id) {
            $data['user_id'] = $request->user_id;
        } else {
            $data['user_id'] = auth()->id();
        }

        $activity = Activity::create($data);
        $driveUploadStatus = [];

        if ($request->hasFile('files')) {
            $driveService = new GoogleDriveService;

            foreach ($request->file('files') as $file) {
                $result = $driveService->upload($file);
                $localPath = $file->store('activities/'.$activity->id, 'public');

                if (isset($result['success']) && $result['success'] === false) {
                    logger()->error('Google Drive upload failed during activity store', [
                        'file' => $file->getClientOriginalName(),
                        'error' => $result['error'] ?? 'unknown error',
                    ]);

                    $driveUploadStatus[] = [
                        'type' => 'danger',
                        'message' => 'Google Drive: No se pudo subir '.$file->getClientOriginalName().'. '.$result['error'],
                    ];
                } else {
                    $driveUploadStatus[] = [
                        'type' => 'success',
                        'message' => 'Google Drive: '.$file->getClientOriginalName().' subido correctamente.',
                    ];
                }

                ActivityFile::create([
                    'activity_id' => $activity->id,
                    'file_name' => $result['file_name'] ?? $file->getClientOriginalName(),
                    'file_path' => $localPath,
                    'file_type' => $result['file_type'] ?? $file->getMimeType(),
                    'file_size' => $result['file_size'] ?? $file->getSize(),
                    'drive_file_id' => $result['file_id'] ?? null,
                    'drive_web_view_link' => $result['web_view_link'] ?? null,
                ]);
            }
        }

        $redirect = redirect()->route('activities.index')->with('success', 'Actividad creada correctamente');

        if (! empty($driveUploadStatus)) {
            $redirect->with('drive_upload_status', $driveUploadStatus);
        }

        return $redirect;
    }

    public function show(Activity $activity)
    {
        if (! $this->userIsAdmin() && $activity->user_id !== auth()->id()) {
            abort(403, 'No tienes acceso a esta actividad.');
        }

        $activity->load(['contact', 'lead', 'user', 'files']);

        return view('activities.show', compact('activity'));
    }

    public function edit(Activity $activity)
    {
        if (! $this->userIsAdmin() && $activity->user_id !== auth()->id()) {
            abort(403, 'No tienes acceso a esta actividad.');
        }

        $contacts = Contact::with('company')
            ->when(! $this->userIsAdmin(), fn ($q) => $q->where('assigned_user_id', auth()->id()))
            ->orderBy('first_name')->get();
        $leads = Lead::with('contact')
            ->when(! $this->userIsAdmin(), fn ($q) => $q->where('assigned_user_id', auth()->id()))
            ->orderBy('title')->get();
        $users = User::where('is_active', true)->orderBy('name')->get();
        $driveService = new GoogleDriveService;
        $activity->load('files');

        return view('activities.edit', compact('activity', 'contacts', 'leads', 'users', 'driveService'));
    }

    public function update(Request $request, Activity $activity)
    {
        if (! $this->userIsAdmin() && $activity->user_id !== auth()->id()) {
            abort(403, 'No tienes acceso a esta actividad.');
        }

        $data = $request->validate([
            'type' => 'required|in:llamada,email,reunion,tarea,nota',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'scheduled_at' => 'nullable|date',
            'contact_id' => 'nullable|exists:contacts,id',
            'lead_id' => 'nullable|exists:leads,id',
        ]);

        if ($this->userIsAdmin() && $request->user_id) {
            $data['user_id'] = $request->user_id;
        }

        $activity->update($data);

        $driveUploadStatus = [];

        if ($request->hasFile('files')) {
            $driveService = new GoogleDriveService;

            foreach ($request->file('files') as $file) {
                $result = $driveService->upload($file);
                $localPath = $file->store('activities/'.$activity->id, 'public');

                if (isset($result['success']) && $result['success'] === false) {
                    logger()->error('Google Drive upload failed during activity update', [
                        'file' => $file->getClientOriginalName(),
                        'error' => $result['error'] ?? 'unknown error',
                    ]);

                    $driveUploadStatus[] = [
                        'type' => 'danger',
                        'message' => 'Google Drive: No se pudo subir '.$file->getClientOriginalName().'. '.$result['error'],
                    ];
                } else {
                    $driveUploadStatus[] = [
                        'type' => 'success',
                        'message' => 'Google Drive: '.$file->getClientOriginalName().' subido correctamente.',
                    ];
                }

                ActivityFile::create([
                    'activity_id' => $activity->id,
                    'file_name' => $result['file_name'] ?? $file->getClientOriginalName(),
                    'file_path' => $localPath,
                    'file_type' => $result['file_type'] ?? $file->getMimeType(),
                    'file_size' => $result['file_size'] ?? $file->getSize(),
                    'drive_file_id' => $result['file_id'] ?? null,
                    'drive_web_view_link' => $result['web_view_link'] ?? null,
                ]);
            }
        }

        $redirect = redirect()->route('activities.index')->with('success', 'Actividad actualizada correctamente');

        if (! empty($driveUploadStatus)) {
            $redirect->with('drive_upload_status', $driveUploadStatus);
        }

        return $redirect;
    }

    public function destroy(Activity $activity)
    {
        if (! $this->userIsAdmin() && $activity->user_id !== auth()->id()) {
            abort(403, 'No tienes acceso a esta actividad.');
        }

        foreach ($activity->files as $file) {
            if ($file->drive_file_id) {
                $driveService = new GoogleDriveService;
                $driveService->delete($file->drive_file_id);
            }
            if ($file->file_path && ! $file->drive_file_id) {
                Storage::disk('public')->delete($file->file_path);
            }
        }

        $activity->delete();

        return back()->with('success', 'Actividad eliminada correctamente');
    }

    public function toggleComplete(Activity $activity)
    {
        if (! $this->userIsAdmin() && $activity->user_id !== auth()->id()) {
            abort(403, 'No tienes acceso a esta actividad.');
        }

        $activity->update(['is_completed' => ! $activity->is_completed]);

        return back()->with('success', $activity->is_completed ? 'Actividad completada' : 'Actividad marcada como pendiente');
    }

    public function deleteFile(ActivityFile $file)
    {
        $activity = $file->activity;

        if (! $this->userIsAdmin() && $activity->user_id !== auth()->id()) {
            abort(403, 'No tienes acceso a este archivo.');
        }

        if ($file->drive_file_id) {
            $driveService = new GoogleDriveService;
            $driveService->delete($file->drive_file_id);
        }

        if ($file->file_path && ! $file->drive_file_id) {
            Storage::disk('public')->delete($file->file_path);
        }

        $file->delete();

        return back()->with('success', 'Archivo eliminado');
    }

    public function downloadFile(ActivityFile $file)
    {
        $activity = $file->activity;

        if (! $this->userIsAdmin() && $activity->user_id !== auth()->id()) {
            abort(403, 'No tienes acceso a este archivo.');
        }

        if ($file->drive_file_id && $file->drive_web_view_link) {
            return redirect($file->drive_web_view_link);
        }

        if (! $file->drive_file_id && $file->file_path) {
            return Storage::disk('public')->download($file->file_path, $file->file_name);
        }

        return back()->with('error', 'Archivo no encontrado');
    }
}
