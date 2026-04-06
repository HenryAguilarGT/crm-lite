<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Contact;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $leads = Lead::with(['contact', 'company', 'user'])
            ->when($request->search, function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%");
            })
            ->when($request->stage, fn ($q, $v) => $q->where('stage', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->assigned_user_id, fn ($q, $v) => $q->where('assigned_user_id', $v))
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('leads.index', compact('leads', 'users'));
    }

    public function create(Request $request)
    {
        $contacts = Contact::with('company')->orderBy('first_name')->get();
        $companies = Company::orderBy('name')->get();
        $users = User::where('is_active', true)->orderBy('name')->get();
        $selectedContact = $request->contact_id ? Contact::find($request->contact_id) : null;

        return view('leads.create', compact('contacts', 'companies', 'users', 'selectedContact'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'contact_id' => 'required|exists:contacts,id',
            'company_id' => 'nullable|exists:companies,id',
            'estimated_value' => 'nullable|numeric',
            'stage' => 'required|in:nuevo,contactado,propuesta,negociacion,ganado,perdido',
            'status' => 'required|in:abierto,ganado,perdido',
            'expected_close_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'assigned_user_id' => 'nullable|exists:users,id',
        ]);

        Lead::create($data);

        return redirect()->route('leads.index')->with('success', 'Lead creado correctamente');
    }

    public function show(Lead $lead)
    {
        $lead->load(['contact', 'company', 'user', 'activities']);

        return view('leads.show', compact('lead'));
    }

    public function edit(Lead $lead)
    {
        $contacts = Contact::with('company')->orderBy('first_name')->get();
        $companies = Company::orderBy('name')->get();
        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('leads.edit', compact('lead', 'contacts', 'companies', 'users'));
    }

    public function update(Request $request, Lead $lead)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'contact_id' => 'required|exists:contacts,id',
            'company_id' => 'nullable|exists:companies,id',
            'estimated_value' => 'nullable|numeric',
            'stage' => 'required|in:nuevo,contactado,propuesta,negociacion,ganado,perdido',
            'status' => 'required|in:abierto,ganado,perdido',
            'expected_close_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'assigned_user_id' => 'nullable|exists:users,id',
        ]);

        $lead->update($data);

        return redirect()->route('leads.index')->with('success', 'Lead actualizado correctamente');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();

        return back()->with('success', 'Lead eliminado correctamente');
    }
}
