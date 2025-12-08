<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\HorariosAdministrativosResource;
use App\Models\HorarioAdministrativos;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Validator;


class HorariosAdministrativos extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) 
    {
        $HorariosAdministrativos = HorarioAdministrativos::all();
        return response()->json($HorariosAdministrativos);
/*
        // Búsqueda
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('periodo', 'like', "%{$search}%")
                  ->orWhere('rfc', 'like', "%{$search}%")
                  ->orWhere('consecutivo_admvo', 'like', "%{$search}%")
                  ->orWhere('tipo_control', 'like', "%{$search}%")
                  ->orWhere('status_horario', 'like', "%{$search}%");
            });
        }

        // Filtro por fechas
        if ($request->has('vigencia_inicial')) {
            $query->where('vigencia_fin', '>=', $request->fecha_inicial);
        }

        if ($request->has('vigencia_inicial')) {
            $query->where('vigencia_fin', '<=', $request->fecha_inicial);
        }

        // Ordenamiento
        $sortBy = $request->get('sort_by', 'HorariosAdministrativos');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        // Paginación
        $perPage = $request->get('per_page', 15);
        $HorariosAdministrativos = $query->paginate($perPage);

        return HorariosAdministrativosResource::collection($HorariosAdministrativos);
*/
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'periodo' => 'required|string|max:5',
            'rfc' => 'required|string|max:13',
            'vigencia_inicio' => 'required|date',
            'vigencia_fin' => 'required|date|after_or_equal:Vigencia_inicio',
            'consecutivo_admvo' => 'required|integer',
            'tipo_control' => 'required|string|max:1',
            'status_horario' => 'required|string|max:1',
            'descripcion_horario' => 'required|string|max:100',
        ], [
            'periodo.required' => 'El nombre es obligatorio',
            'rfc.required' => 'El rfc es obligatorio',
            'vigencia_inicio.required' => 'La fecha vigencia inicial es obligatoria',
            'vigencia_fin.after_or_equal' => 'La fecha vigencia final debe ser posterior o igual a la fecha vigencia inicial',
            'consecutivo_admvo.required' => 'El dato Consecutivo administrativo es obligatorio',
            'tipo_control.required' => 'El tipo de control es obligatorio',
            'status_horario.required' => 'El Estatus de horario es obligatorio',
            'descripcion_horario.required' => 'La Descripcion del horario es obligatorio',
        ]);

        $HorariosAdministrativos = HorarioAdministrativos::create($request->all());
        return response()->json($HorariosAdministrativos, 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
       try {
            $HorariosAdministrativos = HorarioAdministrativos::findOrFail($id);
            return response()->json($HorariosAdministrativos);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Horario Administrativo no encontrada'], 404);
        }

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    $request->validate([
            'periodo' => 'required|string|max:5',
            'rfc' => 'required|string|max:13',
            'vigencia_inicio' => 'required|date',
            'vigencia_fin' => 'required|date|after_or_equal:Vigencia_inicio',
            'consecutivo_admvo' => 'required|integer',
            'tipo_control' => 'required|string|max:1',
            'status_horario' => 'required|string|max:1',
            'descripcion_horario' => 'required|string|max:100',
        ]);

        $HorariosAdministrativos = HorarioAdministrativos::findOrFail($id);
        $HorariosAdministrativos->update($request->all());
        return response()->json($HorariosAdministrativos);
           /* 
        ], [
            'periodo.required' => 'El nombre es obligatorio',
            'rfc.required' => 'El rfc es obligatorio',
            'vigencia_inicio.required' => 'La fecha vigencia inicial es obligatoria',
            'vigencia_fin.after_or_equal' => 'La fecha vigencia final debe ser posterior o igual a la fecha vigencia inicial',
            'consecutivo_admvo.required' => 'El dato Consecutivo administrativo es obligatorio',
            'tipo_control.required' => 'El tipo de control es obligatorio',
            'status_horario.required' => 'El Estatus de horario es obligatorio',
            'descripcion_horario.required' => 'La Descripcion del horario es obligatorio',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $HorariosAdministrativos->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Aseguradora actualizada exitosamente',
            'data' => new HorariosAdministrativosResource($HorariosAdministrativos)
        ]);*/

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
               HorarioAdministrativos::findOrFail($id)->delete();
        return response()->json(null, 204);
}
}