@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>{{ $company->name }}</h4>
                <div>
                    <a href="{{ route('companies.edit', $company) }}" class="btn btn-sm btn-primary">Editar</a>
                    <form method="POST" action="{{ route('companies.destroy', $company) }}" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar empresa?')">Eliminar</button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Industria:</strong> {{ $company->industry ?: '-' }}</p>
                        <p><strong>Teléfono:</strong> {{ $company->phone ?: '-' }}</p>
                        <p><strong>Email:</strong> {{ $company->email ?: '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Website:</strong> {{ $company->website ?: '-' }}</p>
                        <p><strong>Dirección:</strong> {{ $company->address ?: '-' }}</p>
                        <p><strong>Asignado:</strong> {{ $company->user?->name ?: '-' }}</p>
                    </div>
                </div>
                @if($company->notes)
                <div class="mt-3">
                    <strong>Notas:</strong>
                    <p>{{ $company->notes }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header"><h5>Estadísticas</h5></div>
            <div class="card-body">
                <p><strong>Contactos:</strong> {{ $company->contacts->count() }}</p>
                <p><strong>Leads:</strong> {{ $company->leads->count() }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
