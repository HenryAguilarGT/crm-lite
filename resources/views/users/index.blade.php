@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Usuarios</h2>
            @if(Auth::user()->isAdmin())
            <a href="{{ route('users.create') }}" class="btn btn-primary">Crear Usuario</a>
            @endif
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('users.index') }}" class="row g-3">
                    <div class="col-auto">
                        <input type="text" name="search" class="form-control" placeholder="Buscar..." value="{{ request('search') }}">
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
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'primary' }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}">
                                    {{ $user->is_active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                @if($user->id !== auth()->id())
                                <a href="{{ route('users.toggleActive', $user) }}" class="btn btn-sm btn-outline-{{ $user->is_active ? 'warning' : 'success' }}">
                                    {{ $user->is_active ? 'Desactivar' : 'Activar' }}
                                </a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mobile-only">
            @foreach($users as $user)
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $user->name }}</h5>
                    <p class="card-text mb-1"><strong>Email:</strong> {{ $user->email }}</p>
                    <p class="card-text mb-1">
                        <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'primary' }}">{{ $user->role }}</span>
                        <span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}">{{ $user->is_active ? 'Activo' : 'Inactivo' }}</span>
                    </p>
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                    @if($user->id !== auth()->id())
                    <a href="{{ route('users.toggleActive', $user) }}" class="btn btn-sm btn-outline-{{ $user->is_active ? 'warning' : 'success' }}">
                        {{ $user->is_active ? 'Desactivar' : 'Activar' }}
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-3">
            {{ $users->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
