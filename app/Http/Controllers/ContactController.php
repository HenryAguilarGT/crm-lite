<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    private function userIsAdmin()
    {
        return auth()->user()->isAdmin();
    }

    public function index(Request $request)
    {
        $contacts = Contact::with(['company', 'user'])
            ->when(! $this->userIsAdmin(), function ($q) {
                $q->where('assigned_user_id', auth()->id());
            })
            ->when($request->search, function ($q) use ($request) {
                $q->where('first_name', 'like', "%{$request->search}%")
                    ->orWhere('last_name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%")
                    ->orWhere('phone', 'like', "%{$request->search}%");
            })
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->company_id, fn ($q, $v) => $q->where('company_id', $v))
            ->orderBy('first_name')
            ->paginate(10);

        $companies = Company::orderBy('name')->get();

        return view('contacts.index', compact('contacts', 'companies'));
    }

    public function create()
    {
        $companies = Company::orderBy('name')->get();
        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('contacts.create', compact('companies', 'users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'job_title' => 'nullable|string|max:255',
            'source' => 'nullable|string|max:255',
            'status' => 'required|in:nuevo,activo,inactivo',
            'notes' => 'nullable|string',
            'company_id' => 'nullable|exists:companies,id',
        ]);

        if ($this->userIsAdmin() && $request->assigned_user_id) {
            $data['assigned_user_id'] = $request->assigned_user_id;
        } else {
            $data['assigned_user_id'] = auth()->id();
        }

        Contact::create($data);

        return redirect()->route('contacts.index')->with('success', 'Contacto creado correctamente');
    }

    public function show(Contact $contact)
    {
        if (! $this->userIsAdmin() && $contact->assigned_user_id !== auth()->id()) {
            abort(403, 'No tienes acceso a este contacto.');
        }

        $contact->load(['company', 'user', 'leads', 'activities']);

        return view('contacts.show', compact('contact'));
    }

    public function edit(Contact $contact)
    {
        if (! $this->userIsAdmin() && $contact->assigned_user_id !== auth()->id()) {
            abort(403, 'No tienes acceso a este contacto.');
        }

        $companies = Company::orderBy('name')->get();
        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('contacts.edit', compact('contact', 'companies', 'users'));
    }

    public function update(Request $request, Contact $contact)
    {
        if (! $this->userIsAdmin() && $contact->assigned_user_id !== auth()->id()) {
            abort(403, 'No tienes acceso a este contacto.');
        }

        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:50',
            'job_title' => 'nullable|string|max:255',
            'source' => 'nullable|string|max:255',
            'status' => 'required|in:nuevo,activo,inactivo',
            'notes' => 'nullable|string',
            'company_id' => 'nullable|exists:companies,id',
        ]);

        if ($this->userIsAdmin() && $request->assigned_user_id) {
            $data['assigned_user_id'] = $request->assigned_user_id;
        }

        $contact->update($data);

        return redirect()->route('contacts.index')->with('success', 'Contacto actualizado correctamente');
    }

    public function destroy(Contact $contact)
    {
        if (! $this->userIsAdmin() && $contact->assigned_user_id !== auth()->id()) {
            abort(403, 'No tienes acceso a este contacto.');
        }

        $contact->delete();

        return back()->with('success', 'Contacto eliminado correctamente');
    }
}
