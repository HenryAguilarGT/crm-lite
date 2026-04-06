<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $companies = Company::with('user')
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
            'assigned_user_id' => 'nullable|exists:users,id',
        ]);

        Company::create($data);

        return redirect()->route('companies.index')->with('success', 'Empresa creada correctamente');
    }

    public function show(Company $company)
    {
        $company->load(['user', 'contacts', 'leads']);

        return view('companies.show', compact('company'));
    }

    public function edit(Company $company)
    {
        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('companies.edit', compact('company', 'users'));
    }

    public function update(Request $request, Company $company)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'industry' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
            'assigned_user_id' => 'nullable|exists:users,id',
        ]);

        $company->update($data);

        return redirect()->route('companies.index')->with('success', 'Empresa actualizada correctamente');
    }

    public function destroy(Company $company)
    {
        $company->delete();

        return back()->with('success', 'Empresa eliminada correctamente');
    }
}
