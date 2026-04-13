@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Leads</h2>
            <a href="{{ route('leads.create') }}" class="btn btn-primary">Crear Lead</a>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('leads.index') }}" class="row g-3">
                    <div class="col-auto">
                        <input type="text" name="search" class="form-control" placeholder="Buscar por título..." value="{{ request('search') }}">
                    </div>
                    <div class="col-auto">
                        <select name="stage" class="form-select">
                            <option value="">Todas las etapas</option>
                            <option value="nuevo" {{ request('stage') == 'nuevo' ? 'selected' : '' }}>Nuevo</option>
                            <option value="contactado" {{ request('stage') == 'contactado' ? 'selected' : '' }}>Contactado</option>
                            <option value="propuesta" {{ request('stage') == 'propuesta' ? 'selected' : '' }}>Propuesta</option>
                            <option value="negociacion" {{ request('stage') == 'negociacion' ? 'selected' : '' }}>Negociación</option>
                            <option value="ganado" {{ request('stage') == 'ganado' ? 'selected' : '' }}>Ganado</option>
                            <option value="perdido" {{ request('stage') == 'perdido' ? 'selected' : '' }}>Perdido</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <select name="status" class="form-select">
                            <option value="">Todos los estados</option>
                            <option value="abierto" {{ request('status') == 'abierto' ? 'selected' : '' }}>Abierto</option>
                            <option value="ganado" {{ request('status') == 'ganado' ? 'selected' : '' }}>Ganado</option>
                            <option value="perdido" {{ request('status') == 'perdido' ? 'selected' : '' }}>Perdido</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <select name="assigned_user_id" class="form-select">
                            <option value="">Todos los usuarios</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('assigned_user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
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
                            <th>Título</th>
                            <th>Contacto</th>
                            <th>Empresa</th>
                            <th>Valor</th>
                            <th>Etapa</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leads as $lead)
                        <tr>
                            <td><a href="{{ route('leads.show', $lead) }}">{{ $lead->title }}</a></td>
                            <td>{{ $lead->contact?->first_name }} {{ $lead->contact?->last_name }}</td>
                            <td>{{ $lead->company?->name }}</td>
                            <td>{{ $lead->estimated_value ? 'Q' . number_format($lead->estimated_value, 2) : '-' }}</td>
                            <td>{{ $lead->stage }}</td>
                            <td>
                                <span class="badge bg-{{ $lead->status == 'ganado' ? 'success' : ($lead->status == 'perdido' ? 'danger' : 'primary') }}">
                                    {{ $lead->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('leads.edit', $lead) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mobile-only">
            @foreach($leads as $lead)
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"><a href="{{ route('leads.show', $lead) }}">{{ $lead->title }}</a></h5>
                    <p class="card-text mb-1">
                        <strong>Contacto:</strong> {{ $lead->contact?->first_name }} {{ $lead->contact?->last_name }}
                    </p>
                    @if($lead->company)
                    <p class="card-text mb-1"><strong>Empresa:</strong> {{ $lead->company->name }}</p>
                    @endif
                    @if($lead->estimated_value)
                    <p class="card-text mb-1"><strong>Valor:</strong> Q{{ number_format($lead->estimated_value, 2) }}</p>
                    @endif
                    <p class="card-text mb-1">
                        <span class="badge bg-{{ $lead->status == 'ganado' ? 'success' : ($lead->status == 'perdido' ? 'danger' : 'primary') }}">{{ $lead->status }}</span>
                        <span class="badge bg-secondary">{{ $lead->stage }}</span>
                    </p>
                    <a href="{{ route('leads.edit', $lead) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-3">
            {{ $leads->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
