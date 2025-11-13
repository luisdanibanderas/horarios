@extends('layouts.app2')

@section('title', 'Horario Administrativo')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Horario Administrativo</h4>
                    <div>
                        <a href="{{ route('HorariosAdministrativos.edit', $horarios_administrativos->periodo) }}" 
                           class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <a href="{{ route('HorariosAdministrativos.index') }}" 
                           class="btn btn-sm btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th width="30%" class="bg-light">Horario Aministrativos</th>
                                <td>{{ $horarios_administrativos->id }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">periodo</th>
                                <td>{{ $horarios_administrativos->periodo }}</td>
                            </tr>
                            <tr>
                                 <th class="bg-light">rfc</th>
                                <td>{{ $horarios_administrativos->rfc }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">vigencia_inicio</th>
                                <td>
                                    {{ $horarios_administrativos->vigencia_inicio->format('d/m/Y H:i') }}
                                    <small class="text-muted">({{ $horarios_administrativos->vigencia_inicio->diffForHumans() }})</small>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">vigencia_fin</th>
                                <td>{{ $horarios_administrativos->vigencia_fin->format('d/m/Y H:i') }}
                                    <small class="text-muted">({{ $horarios_administrativos->vigencia_fin->diffForHumans() }})</small>
                            </tr>
                            <tr>
                                <th class="bg-light">Consecutivo_admvo</th>
                                <td>{{ $horarios_administrativos->consecutivo_admvo }}</td>
                            </tr>
                            </tr>
                                <th class="bg-light">tipo_control</th>
                                <td>{{ $horarios_administrativos->tipo_control }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">status_horario</th>
                                <td>{{ $horarios_administrativos->status_horario }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">descripcion_horario</th>
                                <td>{{ $horarios_administrativos->descripcion_horario }}</td>
                            </tr>
                            <tr>

                            </tr>
                        </tbody>
                    </table>

                    <!-- Botón de eliminar -->
                    <div class="mt-3">
                        <form action="{{ route('HorariosAdministrativos.destroy', $horarios_administrativos->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('¿Está seguro de eliminar este horario administrativo?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Eliminar Horario administrativo
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
