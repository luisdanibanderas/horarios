@extends('layouts.app2')

@section('title', 'Horario Administrativo')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h2>Lista de Horario Administrativos</h2>
        </div>
        <div class="col text-end">
            <a href="{{ route('HorariosAdministrativos.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nuevo Horario Administrativo
            </a>
        </div>
    </div>

    <!-- Mensajes de éxito/error -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- tabla horario_administrativos-->
    <div class="card">
        <div class="card-body">
            @if($horarios_administrativos->count() > 0)
                <div class="table-horarios_administrativos">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Periodo</th>
                                <th>Rfc</th>
                                <th>Fecha vigencia inicio</th>
                                <th>Fecha vigencia fin</th>
                                <th>Consecutivo administrativo</th>
                                <th>Tipo de control</th>
                                <th>Estatus de horario</th>
                                <th>Descripcion del horario</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($horarios_administrativos as $HorariosAdministrativos)
                                <tr>
                                    <td>{{ $HorariosAdministrativos->periodo }}</td>
                                    <td>{{ $HorariosAdministrativos->rfc }}</td>
                                    <td>{{ $HorariosAdministrativos->vigencia_inicio }}</td>
                                    <td>{{ $HorariosAdministrativos->vigencia_fin }}</td>
                                    <td>{{ $HorariosAdministrativos->consecutivo_admvo }}</td>
                                    <td>{{ $HorariosAdministrativos->tipo_control }}</td>
                                    <td>{{ $HorariosAdministrativos->status_horario }}</td>
                                    <td>{{ $HorariosAdministrativos->descripcion_horario }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('HorariosAdministrativos.show',$HorariosAdministrativos->id) }}" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i> Ver
                                            </a>
                                            <a href="{{ route('HorariosAdministrativos.edit', $HorariosAdministrativos->id) }}" 
                                                class="btn btn-sm btn-warning"
                                                title="Editar">
                                                <i class="bi bi-pencil"></i> Editar
                                            </a>
                                            <form action="{{ route('HorariosAdministrativos.destroy', $HorariosAdministrativos->id) }}" 
                                             method="POST" 
                                             class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                    onclick="return confirm('¿Está seguro de eliminar este Horario Administrativo?')">
                                                    <i class="bi bi-trash"></i> Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> No hay horario administrativo registradas.
                    <a href="{{ route('HorariosAdministrativos.create') }}">Crear la primera</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
