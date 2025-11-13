@extends('layouts.app2')

@section('title', 'Nuevo Horario Administrativo')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Nuevo Horario Administrativo</h4>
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
                    <form action="{{ route('HorariosAdministrativos.store') }}" method="POST">
                        @csrf
                        
                        <!-- Periodo de horario administrativo -->
                        <div class="mb-3">
                            <label for="periodo" class="form-label">
                                Periodo <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('periodo') is-invalid @enderror" 
                                id="periodo" 
                                name="periodo" 
                                value="{{ old('periodo') }}"
                                placeholder="Ej: ASG001"
                                required>
                            @error('periodo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Rfc-->
                        <div class="mb-3">
                            <label for="rfc" class="form-label">
                                Rfc <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('rfc') is-invalid @enderror" 
                                id="rfc" 
                                name="rfc" 
                                value="{{ old('rfc') }}"
                                placeholder="Ej: QUMA470929F37"
                                required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Vigencia Inicio -->
                        <div class="mb-3">
                            <label for="vigencia_inicio" class="form-label">
                                Fecha Inicial <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="datetime-local" 
                                class="form-control @error('vigencia_inicio') is-invalid @enderror" 
                                id="vigencia_inicio" 
                                name="vigencia_inicio" 
                                value="{{ old('vigencia_inicio') }}"
                                required>
                            @error('vigencia_inicio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Vigencia Fin -->
                        <div class="mb-3">
                            <label for="vigencia_fin" class="form-label">
                                vigencia_fin <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="datetime-local" 
                                class="form-control @error('vigencia_fin') is-invalid @enderror" 
                                id="vigencia_fin" 
                                name="vigencia_fin" 
                                value="{{ old('vigencia_fin') }}"
                                required>
                            @error('vigencia_fin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Consecutivo administrativo -->
                        <div class="mb-3">
                            <label for="consecutivo_admvo" class="form-label">
                                Número de Seguro <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('consecutivo_admvo') is-invalid @enderror" 
                                id="consecutivo_admvo" 
                                name="consecutivo_admvo" 
                                value="{{ old('consecutivo_admvo') }}"
                                placeholder="Ej: SEG-2024-001"
                                required>
                            @error('consecutivo_admvo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tipo Control-->
                        <div class="mb-3">
                            <label for="tipo_control" class="form-label">
                                Nombre tipo control <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('tipo_control') is-invalid @enderror" 
                                id="tipo_control" 
                                name="tipo_control" 
                                value="{{ old('tipo_control') }}"
                                placeholder="Ej: 23930162"
                                required>
                            @error('tipo_control')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Estatus Horario-->
                        <div class="mb-3">
                            <label for="status_horario" class="form-label">
                                Estatus_horario <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('status_horario') is-invalid @enderror" 
                                id="status_horario" 
                                name="status_horario" 
                                value="{{ old('status_horario') }}"
                                placeholder="Ej: SEG-2024-001"
                                required>
                            @error('status_horario')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Descripcion Horario-->
                        <div class="mb-3">
                            <label for="descripcion_horario" class="form-label">
                                descripcion_horario <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('descripcion_horario') is-invalid @enderror" 
                                id="descripcion_horario" 
                                name="descripcion_horario" 
                                value="{{ old('descripcion_horario') }}"
                                placeholder="Ej: SEG-2024-001"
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
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Guardar Horario Administrativo
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
