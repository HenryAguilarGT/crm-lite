@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12 mb-4">
        <h2>Dashboard</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="mb-0">{{ $stats['companies'] }}</h3>
                <p class="text-muted mb-0">Empresas</p>
                <a href="{{ route('companies.index') }}" class="stretched-link"></a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="mb-0">{{ $stats['contacts'] }}</h3>
                <p class="text-muted mb-0">Contactos</p>
                <a href="{{ route('contacts.index') }}" class="stretched-link"></a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="mb-0">{{ $stats['leads'] }}</h3>
                <p class="text-muted mb-0">Leads</p>
                <a href="{{ route('leads.index') }}" class="stretched-link"></a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="mb-0">{{ $stats['leads_won'] }}</h3>
                <p class="text-muted mb-0">Leads Ganados</p>
                <a href="{{ route('leads.index') }}?status=ganado" class="stretched-link"></a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="mb-0 text-danger">{{ $stats['leads_lost'] }}</h3>
                <p class="text-muted mb-0">Leads Perdidos</p>
                <a href="{{ route('leads.index') }}?status=perdido" class="stretched-link"></a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="mb-0 text-warning">{{ $stats['pending_activities'] }}</h3>
                <p class="text-muted mb-0">Actividades Pendientes</p>
                <a href="{{ route('activities.index') }}?is_completed=0" class="stretched-link"></a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="mb-0">{{ $stats['upcoming_activities'] }}</h3>
                <p class="text-muted mb-0">Próximas Actividades</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="mb-0">Q{{ number_format($stats['total_value'], 0) }}</h3>
                <p class="text-muted mb-0">Valor Leads Abiertos</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Últimos Contactos</h5>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Empresa</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentContacts as $contact)
                        <tr>
                            <td><a href="{{ route('contacts.show', $contact) }}">{{ $contact->first_name }} {{ $contact->last_name }}</a></td>
                            <td>{{ $contact->company?->name ?: '-' }}</td>
                            <td><span class="badge bg-{{ $contact->status == 'activo' ? 'success' : ($contact->status == 'nuevo' ? 'primary' : 'secondary') }}">{{ $contact->status }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center">Sin contactos</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Últimos Leads</h5>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Estado</th>
                            <th>Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentLeads as $lead)
                        <tr>
                            <td><a href="{{ route('leads.show', $lead) }}">{{ $lead->title }}</a></td>
                            <td><span class="badge bg-{{ $lead->status == 'ganado' ? 'success' : ($lead->status == 'perdido' ? 'danger' : 'primary') }}">{{ $lead->status }}</span></td>
                            <td>{{ $lead->estimated_value ? 'Q' . number_format($lead->estimated_value, 2) : '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center">Sin leads</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
