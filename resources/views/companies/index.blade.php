@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Empresas</h2>
            <a href="{{ route('companies.create') }}" class="btn btn-primary">Crear Empresa</a>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('companies.index') }}" class="row g-3">
                    <div class="col-auto">
                        <input type="text" name="search" class="form-control" placeholder="Buscar por nombre, email o teléfono..." value="{{ request('search') }}">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-secondary">Buscar</button>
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
                            <th>Industria</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Asignado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($companies as $company)
                        <tr>
                            <td>
                                <a href="{{ route('companies.show', $company) }}">{{ $company->name }}</a>
                            </td>
                            <td>{{ $company->industry }}</td>
                            <td>{{ $company->phone }}</td>
                            <td>{{ $company->email }}</td>
                            <td>{{ $company->user?->name }}</td>
                            <td>
                                <a href="{{ route('companies.edit', $company) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mobile-only">
            @foreach($companies as $company)
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <a href="{{ route('companies.show', $company) }}">{{ $company->name }}</a>
                    </h5>
                    @if($company->industry)
                    <p class="card-text mb-1"><strong>Industria:</strong> {{ $company->industry }}</p>
                    @endif
                    @if($company->phone)
                    <p class="card-text mb-1"><strong>Teléfono:</strong> {{ $company->phone }}</p>
                    @endif
                    @if($company->email)
                    <p class="card-text mb-1"><strong>Email:</strong> {{ $company->email }}</p>
                    @endif
                    @if($company->user)
                    <p class="card-text mb-1"><strong>Asignado:</strong> {{ $company->user->name }}</p>
                    @endif
                    <a href="{{ route('companies.edit', $company) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-3">
            {{ $companies->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
