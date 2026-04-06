@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>{{ $lead->title }}</h4>
                <div>
                    <a href="{{ route('leads.edit', $lead) }}" class="btn btn-sm btn-primary">Editar</a>
                    <form method="POST" action="{{ route('leads.destroy', $lead) }}" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar lead?')">Eliminar</button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Contacto:</strong> <a href="{{ route('contacts.show', $lead->contact) }}">{{ $lead->contact?->first_name }} {{ $lead->contact?->last_name }}</a></p>
                        <p><strong>Empresa:</strong> {{ $lead->company?->name ?: '-' }}</p>
                        <p><strong>Valor Estimado:</strong> {{ $lead->estimated_value ? '$' . number_format($lead->estimated_value, 2) : '-' }}</p>
                        <p><strong>Fecha de Cierre:</strong> {{ $lead->expected_close_date?->format('d/m/Y') ?: '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Etapa:</strong> <span class="badge bg-primary">{{ $lead->stage }}</span></p>
                        <p><strong>Estado:</strong> <span class="badge bg-{{ $lead->status == 'ganado' ? 'success' : ($lead->status == 'perdido' ? 'danger' : 'primary') }}">{{ $lead->status }}</span></p>
                        <p><strong>Asignado:</strong> {{ $lead->user?->name ?: '-' }}</p>
                        <p><strong>Creado:</strong> {{ $lead->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>
                @if($lead->notes)
                <div class="mt-3">
                    <strong>Notas:</strong>
                    <p>{{ $lead->notes }}</p>
                </div>
                @endif
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Actividades</h5>
                <a href="{{ route('activities.create') }}?lead_id={{ $lead->id }}" class="btn btn-sm btn-primary">+</a>
            </div>
            <div class="card-body">
                @forelse($lead->activities()->orderBy('scheduled_at', 'desc')->limit(10)->get() as $activity)
                <div class="border-bottom pb-2 mb-2">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $activity->subject }}</strong>
                        @if($activity->is_completed)
                        <span class="badge bg-success">Completada</span>
                        @else
                        <span class="badge bg-warning">Pendiente</span>
                        @endif
                    </div>
                    <small class="text-muted">{{ $activity->type }} - {{ $activity->scheduled_at?->format('d/m/Y') ?: 'Sin fecha' }}</small>
                    <div>
                        <a href="{{ route('activities.toggleComplete', $activity) }}" class="badge bg-{{ $activity->is_completed ? 'secondary' : 'success' }} text-decoration-none">
                            {{ $activity->is_completed ? 'Marcar pendiente' : 'Completar' }}
                        </a>
                    </div>
                </div>
                @empty
                <p class="text-muted">Sin actividades</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
