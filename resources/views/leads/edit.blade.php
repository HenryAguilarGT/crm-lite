@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card">
            <div class="card-header">
                <h4>Editar Lead</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('leads.update', $lead) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Título *</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $lead->title) }}">
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contacto *</label>
                        <select name="contact_id" class="form-select @error('contact_id') is-invalid @enderror">
                            @foreach($contacts as $contact)
                            <option value="{{ $contact->id }}" {{ $lead->contact_id == $contact->id ? 'selected' : '' }}>
                                {{ $contact->first_name }} {{ $contact->last_name }} {{ $contact->company ? "({$contact->company->name})" : '' }}
                            </option>
                            @endforeach
                        </select>
                        @error('contact_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Empresa</label>
                        <select name="company_id" class="form-select">
                            <option value="">-- Sin empresa --</option>
                            @foreach($companies as $company)
                            <option value="{{ $company->id }}" {{ $lead->company_id == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Valor Estimado</label>
                        <input type="number" name="estimated_value" class="form-control" step="0.01" value="{{ old('estimated_value', $lead->estimated_value) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Etapa *</label>
                        <select name="stage" class="form-select @error('stage') is-invalid @enderror">
                            <option value="nuevo" {{ $lead->stage == 'nuevo' ? 'selected' : '' }}>Nuevo</option>
                            <option value="contactado" {{ $lead->stage == 'contactado' ? 'selected' : '' }}>Contactado</option>
                            <option value="propuesta" {{ $lead->stage == 'propuesta' ? 'selected' : '' }}>Propuesta</option>
                            <option value="negociacion" {{ $lead->stage == 'negociacion' ? 'selected' : '' }}>Negociación</option>
                            <option value="ganado" {{ $lead->stage == 'ganado' ? 'selected' : '' }}>Ganado</option>
                            <option value="perdido" {{ $lead->stage == 'perdido' ? 'selected' : '' }}>Perdido</option>
                        </select>
                        @error('stage') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estado *</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="abierto" {{ $lead->status == 'abierto' ? 'selected' : '' }}>Abierto</option>
                            <option value="ganado" {{ $lead->status == 'ganado' ? 'selected' : '' }}>Ganado</option>
                            <option value="perdido" {{ $lead->status == 'perdido' ? 'selected' : '' }}>Perdido</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha de Cierre Esperada</label>
                        <input type="date" name="expected_close_date" class="form-control" value="{{ old('expected_close_date', $lead->expected_close_date?->format('Y-m-d')) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notas</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $lead->notes) }}</textarea>
                    </div>
                    @if(Auth::user()->isAdmin())
                    <div class="mb-3">
                        <label class="form-label">Asignar a usuario</label>
                        <select name="assigned_user_id" class="form-select">
                            <option value="">-- Sin asignar --</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $lead->assigned_user_id == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="{{ route('leads.index') }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
