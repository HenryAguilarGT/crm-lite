@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Contactos</h2>
            <a href="{{ route('contacts.create') }}" class="btn btn-primary">Crear Contacto</a>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('contacts.index') }}" class="row g-3">
                    <div class="col-auto">
                        <input type="text" name="search" class="form-control" placeholder="Buscar..." value="{{ request('search') }}">
                    </div>
                    <div class="col-auto">
                        <select name="status" class="form-select">
                            <option value="">Todos los estados</option>
                            <option value="nuevo" {{ request('status') == 'nuevo' ? 'selected' : '' }}>Nuevo</option>
                            <option value="activo" {{ request('status') == 'activo' ? 'selected' : '' }}>Activo</option>
                            <option value="inactivo" {{ request('status') == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <select name="company_id" class="form-select">
                            <option value="">Todas las empresas</option>
                            @foreach($companies as $company)
                            <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-secondary">Filtrar</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card desktop-only">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Empresa</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contacts as $contact)
                        <tr>
                            <td>
                                <a href="{{ route('contacts.show', $contact) }}">{{ $contact->first_name }} {{ $contact->last_name }}</a>
                            </td>
                            <td>{{ $contact->company?->name }}</td>
                            <td>{{ $contact->email }}</td>
                            <td>{{ $contact->phone }}</td>
                            <td>
                                <span class="badge bg-{{ $contact->status == 'activo' ? 'success' : ($contact->status == 'nuevo' ? 'primary' : 'secondary') }}">
                                    {{ $contact->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mobile-only">
            @foreach($contacts as $contact)
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <a href="{{ route('contacts.show', $contact) }}">{{ $contact->first_name }} {{ $contact->last_name }}</a>
                    </h5>
                    @if($contact->company)
                    <p class="card-text mb-1"><strong>Empresa:</strong> {{ $contact->company->name }}</p>
                    @endif
                    @if($contact->email)
                    <p class="card-text mb-1"><strong>Email:</strong> {{ $contact->email }}</p>
                    @endif
                    @if($contact->phone)
                    <p class="card-text mb-1"><strong>Teléfono:</strong> {{ $contact->phone }}</p>
                    @endif
                    <p class="card-text mb-1">
                        <span class="badge bg-{{ $contact->status == 'activo' ? 'success' : ($contact->status == 'nuevo' ? 'primary' : 'secondary') }}">{{ $contact->status }}</span>
                    </p>
                    <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-3">
            {{ $contacts->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
