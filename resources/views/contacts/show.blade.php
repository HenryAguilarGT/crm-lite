@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>{{ $contact->first_name }} {{ $contact->last_name }}</h4>
                <div>
                    <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-sm btn-primary">Editar</a>
                    <form method="POST" action="{{ route('contacts.destroy', $contact) }}" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar contacto?')">Eliminar</button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Empresa:</strong> {{ $contact->company?->name ?: '-' }}</p>
                        <p><strong>Email:</strong> {{ $contact->email ?: '-' }}</p>
                        <p><strong>Teléfono:</strong> {{ $contact->phone ?: '-' }}</p>
                        <p><strong>Cargo:</strong> {{ $contact->job_title ?: '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Fuente:</strong> {{ $contact->source ?: '-' }}</p>
                        <p><strong>Estado:</strong> <span class="badge bg-{{ $contact->status == 'activo' ? 'success' : ($contact->status == 'nuevo' ? 'primary' : 'secondary') }}">{{ $contact->status }}</span></p>
                        <p><strong>Asignado:</strong> {{ $contact->user?->name ?: '-' }}</p>
                    </div>
                </div>
                @if($contact->notes)
                <div class="mt-3">
                    <strong>Notas:</strong>
                    <p>{{ $contact->notes }}</p>
                </div>
                @endif
            </div>
        </div>

        @if($contact->leads->count())
        <div class="card mb-3">
            <div class="card-header"><h5>Leads Relacionados</h5></div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Estado</th>
                            <th>Etapa</th>
                            <th>Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contact->leads as $lead)
                        <tr>
                            <td><a href="{{ route('leads.show', $lead) }}">{{ $lead->title }}</a></td>
                            <td><span class="badge bg-{{ $lead->status == 'ganado' ? 'success' : ($lead->status == 'perdido' ? 'danger' : 'primary') }}">{{ $lead->status }}</span></td>
                            <td>{{ $lead->stage }}</td>
                            <td>{{ $lead->estimated_value ? 'Q' . number_format($lead->estimated_value, 2) : '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Actividades</h5>
                <a href="{{ route('activities.create') }}?contact_id={{ $contact->id }}" class="btn btn-sm btn-primary">+</a>
            </div>
            <div class="card-body">
                @forelse($contact->activities()->orderBy('scheduled_at', 'desc')->limit(10)->get() as $activity)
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
