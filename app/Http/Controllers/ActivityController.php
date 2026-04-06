<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Contact;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $activities = Activity::with(['contact', 'lead', 'user'])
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
        $contacts = Contact::with('company')->orderBy('first_name')->get();
        $leads = Lead::orderBy('title')->get();
        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('activities.create', compact('contacts', 'leads', 'users'))->with('contact_id', $request->contact_id)->with('lead_id', $request->lead_id);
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
            'user_id' => 'nullable|exists:users,id',
        ]);

        $data['is_completed'] = false;

        Activity::create($data);

        return redirect()->route('activities.index')->with('success', 'Actividad creada correctamente');
    }

    public function edit(Activity $activity)
    {
        $contacts = Contact::with('company')->orderBy('first_name')->get();
        $leads = Lead::orderBy('title')->get();
        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('activities.edit', compact('activity', 'contacts', 'leads', 'users'));
    }

    public function update(Request $request, Activity $activity)
    {
        $data = $request->validate([
            'type' => 'required|in:llamada,email,reunion,tarea,nota',
            'subject' => 'required|string|max:255',
            'description' => 'nullable|string',
            'scheduled_at' => 'nullable|date',
            'contact_id' => 'nullable|exists:contacts,id',
            'lead_id' => 'nullable|exists:leads,id',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $activity->update($data);

        return redirect()->route('activities.index')->with('success', 'Actividad actualizada correctamente');
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();

        return back()->with('success', 'Actividad eliminada correctamente');
    }

    public function toggleComplete(Activity $activity)
    {
        $activity->update(['is_completed' => ! $activity->is_completed]);

        return back()->with('success', $activity->is_completed ? 'Actividad completada' : 'Actividad marcada como pendiente');
    }
}
