@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card">
            <div class="card-header">
                <h4>Configuración de la Empresa</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3 text-center">
                        @if($settings->logo)
                        <img src="{{ asset('storage/' . $settings->logo) }}" alt="Logo" class="img-thumbnail mb-3" style="max-height: 120px">
                        <br>
                        @endif
                        <label class="form-label">Logo</label>
                        <input type="file" name="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/*">
                        @error('logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nombre de la Empresa</label>
                        <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $settings->company_name) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Propietario</label>
                        <input type="text" name="owner_name" class="form-control" value="{{ old('owner_name', $settings->owner_name) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $settings->email) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $settings->phone) }}">
                    </div>

                    <button type="submit" class="btn btn-primary">Guardar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
