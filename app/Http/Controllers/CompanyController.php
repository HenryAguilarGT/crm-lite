<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    private function userIsAdmin()
    {
        return auth()->user()->isAdmin();
    }

    public function index(Request $request)
    {
        $companies = Company::with('user')
            ->when(! $this->userIsAdmin(), function ($q) {
                $q->where('assigned_user_id', auth()->id());
            })
            ->when($request->search, function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%")
                    ->orWhere('phone', 'like', "%{$request->search}%");
            })
            ->orderBy('name')
            ->paginate(10);

        return view('companies.index', compact('companies'));
    }

    public function create()
    {
        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('companies.create', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'industry' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        if ($this->userIsAdmin() && $request->assigned_user_id) {
            $data['assigned_user_id'] = $request->assigned_user_id;
        } else {
            $data['assigned_user_id'] = auth()->id();
        }

        Company::create($data);

        return redirect()->route('companies.index')->with('success', 'Empresa creada correctamente');
    }

    public function show(Company $company)
    {
        if (! $this->userIsAdmin() && $company->assigned_user_id !== auth()->id()) {
            abort(403, 'No tienes acceso a esta empresa.');
        }

        $company->load(['user', 'contacts', 'leads']);

        return view('companies.show', compact('company'));
    }

    public function edit(Company $company)
    {
        if (! $this->userIsAdmin() && $company->assigned_user_id !== auth()->id()) {
            abort(403, 'No tienes acceso a esta empresa.');
        }

        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('companies.edit', compact('company', 'users'));
    }

    public function update(Request $request, Company $company)
    {
        if (! $this->userIsAdmin() && $company->assigned_user_id !== auth()->id()) {
            abort(403, 'No tienes acceso a esta empresa.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'industry' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        if ($this->userIsAdmin() && $request->assigned_user_id) {
            $data['assigned_user_id'] = $request->assigned_user_id;
        }

        $company->update($data);

        return redirect()->route('companies.index')->with('success', 'Empresa actualizada correctamente');
    }

    public function destroy(Company $company)
    {
        if (! $this->userIsAdmin() && $company->assigned_user_id !== auth()->id()) {
            abort(403, 'No tienes acceso a esta empresa.');
        }

        $company->delete();

        return back()->with('success', 'Empresa eliminada correctamente');
    }
}
