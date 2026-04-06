@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card">
            <div class="card-header">
                <h4>Crear Actividad</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('activities.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Tipo *</label>
                        <select name="type" class="form-select @error('type') is-invalid @enderror">
                            <option value="llamada">Llamada</option>
                            <option value="email">Email</option>
                            <option value="reunion">Reunión</option>
                            <option value="tarea">Tarea</option>
                            <option value="nota">Nota</option>
                        </select>
                        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Asunto *</label>
                        <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject') }}">
                        @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha Programada</label>
                        <input type="datetime-local" name="scheduled_at" class="form-control" value="{{ old('scheduled_at') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contacto</label>
                        <select name="contact_id" class="form-select">
                            <option value="">-- Sin contacto --</option>
                            @foreach($contacts as $contact)
                            <option value="{{ $contact->id }}">{{ $contact->first_name }} {{ $contact->last_name }} {{ $contact->company ? "({$contact->company->name})" : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lead</label>
                        <select name="lead_id" class="form-select">
                            <option value="">-- Sin lead --</option>
                            @foreach($leads as $lead)
                            <option value="{{ $lead->id }}">{{ $lead->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Asignar a usuario</label>
                        <select name="user_id" class="form-select">
                            <option value="">-- Yo mismo --</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Crear</button>
                    <a href="{{ route('activities.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
