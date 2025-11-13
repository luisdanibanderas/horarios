@extends('layouts.app2')

@section('title', 'Editar Horario Administrativo')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Editar Horario Administrativo</h4>
                </div>
                <div class="card-body">
                    
                    <!-- Mostrar errores de validación -->
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <strong>¡Error!</strong> Por favor corrija los siguientes errores:
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Formulario -->
                    <form action="{{ route('HorariosAdministrativos.update', $HorariosAdministrativos->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Horario Administrativo (Solo lectura) -->
                        <div class="mb-3">
                            <label for="HorariosAdministrativos" class="form-label">
                                Horario Administrativos
                            </label>
                            <input 
                                type="text" 
                                class="form-control bg-light" 
                                id="HorariosAdministrativos" 
                                value="{{ $HorariosAdministrativos->id }}"
                                readonly
                                disabled>
                            <small class="text-muted">El horario administrativo no se puede modificar</small>
                        </div>

                        <!-- Periodo -->
                        <div class="mb-3">
                            <label for="periodo" class="form-label">
                                Periodo <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('periodo') is-invalid @enderror" 
                                id="periodo" 
                                name="periodo" 
                                value="{{ old('periodo', $HorariosAdministrativos->periodo) }}"
                                required>
                            @error('periodo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Rfc -->
                        <div class="mb-3">
                            <label for="rfc" class="form-label">
                                Rfc<span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('rfc') is-invalid @enderror" 
                                id="rfc" 
                                name="rfc" 
                                value="{{ old('rfc', $HorariosAdministrativos->rfc) }}"
                                required>
                            @error('rfc')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Vigencia Inicio-->
                        <div class="mb-3">
                            <label for="vigencia_inicio" class="form-label">
                                Vigencia Inicio<span class="text-danger">*</span>
                            </label>
                            <input 
                                type="datetime-local" 
                                class="form-control @error('vigencia_inicio') is-invalid @enderror" 
                                id="vigencia_inicio" 
                                name="vigencia_inicio" 
                                value="{{ old('vigencia_inicio', $HorariosAdministrativos->vigencia_inicio->format('Y-m-d\TH:i')) }}"
                                required>
                            @error('vigencia_inicio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Vigencia Fin-->
                        <div class="mb-3">
                            <label for="vigencia_fin" class="form-label">
                                Vigencia Fin <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="datetime-local" 
                                class="form-control @error('vigencia_fin') is-invalid @enderror" 
                                id="vigencia_fin" 
                                name="vigencia_fin" 
                                value="{{ old('vigencia_fin', $HorariosAdministrativos->vigencia_fin->format('Y-m-d\TH:i')) }}"
                                required>
                            @error('vigencia_fin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Consecutivo Administrativo -->
                        <div class="mb-3">
                            <label for="consecutivo_admvo" class="form-label">
                                Consecutivo Administrativo <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('consecutivo_admvo') is-invalid @enderror" 
                                id="consecutivo_admvo" 
                                name="consecutivo_admvo" 
                                value="{{ old('consecutivo_admvo', $HorariosAdministrativos->consecutivo_admvo) }}"
                                required>
                            @error('consecutivo_admvo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                            <!-- Tipo Control -->
                        <div class="mb-3">
                            <label for="tipo_control" class="form-label">
                                Tipo Control <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('tipo_control') is-invalid @enderror" 
                                id="tipo_control" 
                                name="tipo_control" 
                                value="{{ old('tipo_control', $HorariosAdministrativos->tipo_control) }}"
                                required>
                            @error('tipo_control')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                         <!-- Estatus Horario-->
                        <div class="mb-3">
                            <label for="status_horario" class="form-label">
                                Estatus Horario <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('status_horario') is-invalid @enderror" 
                                id="status_horario" 
                                name="status_horario" 
                                value="{{ old('status_horario', $HorariosAdministrativos->status_horario) }}"
                                required>
                            @error('status_horario')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                         <!-- Descripcion Horario--> 
                        <div class="mb-3">
                            <label for="descripcion_horario" class="form-label">
                                Descripcion Horario <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('descripcion_horario') is-invalid @enderror" 
                                id="descripcion_horario" 
                                name="descripcion_horario" 
                                value="{{ old('descripcion_horario', $HorariosAdministrativos->descripcion_horario) }}" 
                                required>
                            @error('descripcion_horario')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Botones -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('HorariosAdministrativos.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-save"></i> Actualizar el horario_administrativos
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
