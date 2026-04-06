@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card">
            <div class="card-header">
                <h4>Editar Actividad</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('activities.update', $activity) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Tipo *</label>
                        <select name="type" class="form-select @error('type') is-invalid @enderror">
                            <option value="llamada" {{ $activity->type == 'llamada' ? 'selected' : '' }}>Llamada</option>
                            <option value="email" {{ $activity->type == 'email' ? 'selected' : '' }}>Email</option>
                            <option value="reunion" {{ $activity->type == 'reunion' ? 'selected' : '' }}>Reunión</option>
                            <option value="tarea" {{ $activity->type == 'tarea' ? 'selected' : '' }}>Tarea</option>
                            <option value="nota" {{ $activity->type == 'nota' ? 'selected' : '' }}>Nota</option>
                        </select>
                        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Asunto *</label>
                        <input type="text" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject', $activity->subject) }}">
                        @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $activity->description) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha Programada</label>
                        <input type="datetime-local" name="scheduled_at" class="form-control" value="{{ old('scheduled_at', $activity->scheduled_at?->format('Y-m-d\TH:i')) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contacto</label>
                        <select name="contact_id" class="form-select">
                            <option value="">-- Sin contacto --</option>
                            @foreach($contacts as $contact)
                            <option value="{{ $contact->id }}" {{ $activity->contact_id == $contact->id ? 'selected' : '' }}>{{ $contact->first_name }} {{ $contact->last_name }} {{ $contact->company ? "({$contact->company->name})" : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lead</label>
                        <select name="lead_id" class="form-select">
                            <option value="">-- Sin lead --</option>
                            @foreach($leads as $lead)
                            <option value="{{ $lead->id }}" {{ $activity->lead_id == $lead->id ? 'selected' : '' }}>{{ $lead->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Asignar a usuario</label>
                        <select name="user_id" class="form-select">
                            <option value="">-- Yo mismo --</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $activity->user_id == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="{{ route('activities.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
