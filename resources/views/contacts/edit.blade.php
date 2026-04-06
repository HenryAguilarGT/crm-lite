@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card">
            <div class="card-header">
                <h4>Editar Contacto</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('contacts.update', $contact) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name', $contact->first_name) }}">
                        @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Apellido</label>
                        <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $contact->last_name) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Empresa</label>
                        <select name="company_id" class="form-select">
                            <option value="">-- Sin empresa --</option>
                            @foreach($companies as $company)
                            <option value="{{ $company->id }}" {{ $contact->company_id == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $contact->email) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $contact->phone) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cargo</label>
                        <input type="text" name="job_title" class="form-control" value="{{ old('job_title', $contact->job_title) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fuente</label>
                        <input type="text" name="source" class="form-control" value="{{ old('source', $contact->source) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estado *</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="nuevo" {{ $contact->status == 'nuevo' ? 'selected' : '' }}>Nuevo</option>
                            <option value="activo" {{ $contact->status == 'activo' ? 'selected' : '' }}>Activo</option>
                            <option value="inactivo" {{ $contact->status == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notas</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $contact->notes) }}</textarea>
                    </div>
                    @if(Auth::user()->isAdmin())
                    <div class="mb-3">
                        <label class="form-label">Asignar a usuario</label>
                        <select name="assigned_user_id" class="form-select">
                            <option value="">-- Sin asignar --</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $contact->assigned_user_id == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
