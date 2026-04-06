@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Actividades</h2>
            <a href="{{ route('activities.create') }}" class="btn btn-primary">Crear Actividad</a>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('activities.index') }}" class="row g-3">
                    <div class="col-auto">
                        <input type="text" name="search" class="form-control" placeholder="Buscar..." value="{{ request('search') }}">
                    </div>
                    <div class="col-auto">
                        <select name="type" class="form-select">
                            <option value="">Todos los tipos</option>
                            <option value="llamada" {{ request('type') == 'llamada' ? 'selected' : '' }}>Llamada</option>
                            <option value="email" {{ request('type') == 'email' ? 'selected' : '' }}>Email</option>
                            <option value="reunion" {{ request('type') == 'reunion' ? 'selected' : '' }}>Reunión</option>
                            <option value="tarea" {{ request('type') == 'tarea' ? 'selected' : '' }}>Tarea</option>
                            <option value="nota" {{ request('type') == 'nota' ? 'selected' : '' }}>Nota</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <select name="is_completed" class="form-select">
                            <option value="">Todos los estados</option>
                            <option value="0" {{ request('is_completed') === '0' ? 'selected' : '' }}>Pendiente</option>
                            <option value="1" {{ request('is_completed') == '1' ? 'selected' : '' }}>Completada</option>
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
                            <th>Tipo</th>
                            <th>Asunto</th>
                            <th>Contacto</th>
                            <th>Lead</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activities as $activity)
                        <tr>
                            <td>
                                <span class="badge bg-{{ $activity->type == 'llamada' ? 'info' : ($activity->type == 'email' ? 'warning' : ($activity->type == 'reunion' ? 'primary' : 'secondary')) }}">
                                    {{ $activity->type }}
                                </span>
                            </td>
                            <td>{{ $activity->subject }}</td>
                            <td>{{ $activity->contact?->first_name }} {{ $activity->contact?->last_name }}</td>
                            <td>{{ $activity->lead?->title }}</td>
                            <td>{{ $activity->scheduled_at?->format('d/m/Y H:i') ?: '-' }}</td>
                            <td>
                                @if($activity->is_completed)
                                <span class="badge bg-success">Completada</span>
                                @else
                                <span class="badge bg-warning">Pendiente</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('activities.edit', $activity) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                <a href="{{ route('activities.toggleComplete', $activity) }}" class="btn btn-sm btn-outline-{{ $activity->is_completed ? 'warning' : 'success' }}">
                                    {{ $activity->is_completed ? 'Pendiente' : 'Completar' }}
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mobile-only">
            @foreach($activities as $activity)
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $activity->subject }}</h5>
                    <p class="card-text mb-1">
                        <span class="badge bg-{{ $activity->type == 'llamada' ? 'info' : ($activity->type == 'email' ? 'warning' : ($activity->type == 'reunion' ? 'primary' : 'secondary')) }}">{{ $activity->type }}</span>
                        @if($activity->is_completed)
                        <span class="badge bg-success">Completada</span>
                        @else
                        <span class="badge bg-warning">Pendiente</span>
                        @endif
                    </p>
                    @if($activity->contact)
                    <p class="card-text mb-1"><strong>Contacto:</strong> {{ $activity->contact->first_name }} {{ $activity->contact->last_name }}</p>
                    @endif
                    @if($activity->lead)
                    <p class="card-text mb-1"><strong>Lead:</strong> {{ $activity->lead->title }}</p>
                    @endif
                    <p class="card-text mb-1"><strong>Fecha:</strong> {{ $activity->scheduled_at?->format('d/m/Y H:i') ?: 'Sin fecha' }}</p>
                    <a href="{{ route('activities.edit', $activity) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                    <a href="{{ route('activities.toggleComplete', $activity) }}" class="btn btn-sm btn-outline-{{ $activity->is_completed ? 'warning' : 'success' }}">
                        {{ $activity->is_completed ? 'Pendiente' : 'Completar' }}
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-3">
            {{ $activities->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
