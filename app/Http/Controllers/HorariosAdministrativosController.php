<?php

namespace App\Http\Controllers;

use App\Models\HorarioAdministrativos;
use Illuminate\Http\Request;

class HorariosAdministrativosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $horarios_administrativos = HorarioAdministrativos::orderBy('id')->get();
        
        return view('HorariosAdministrativos.index', compact('horarios_administrativos'));   
    }

    /**
     * Show the form for creating a new resource. 
     */
    public function create()
    {
        return view('HorariosAdministrativos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd($request);
        $validatedData = $request->validate([
            'periodo' => 'required|string|max:5|',
            'rfc' => 'required|string|max:13',
            'vigencia_inicio' => 'required|date',
            'vigencia_fin' => 'nullable|date|after_or_equal:vigencia_inicio',
            'consecutivo_admvo' => 'required|integer|max:255',
            'tipo_control' => 'nullable|string|max:1',
            'status_horario' => 'nullable|string|max:1',
            'descripcion_horario' => 'required|string|max:100',

        ], [
            // Mensajes personalizados
            'periodo' => 'La clave del periodo es obligatoria',
            'rfc' => 'Esta clave ya existe',
            'vigencia_inicio' => 'La fecha inicial es obligatoria',
            'vigencia_fin' => 'La fecha final es obligatoria',
            'consecutivo_admvo' => 'El numero de seguro es incorrecto',
            'tipo_control' => 'El tipo de control es incorrecto',
            'status_horario' => 'El estatus de horario es incorrecto',
            'descripcion_horario' => 'El nombre es obligatorio',
        ]);
        //dd($validatedData);
        try {
        HorarioAdministrativos::create ($validatedData);
        return redirect()
        ->route('HorariosAdministrativos.index')
        ->with ('succes', 'horarios_administrativos creada exitosamente.');
                        
        } catch (\Exception $e) {
            // Redireccionar con mensaje de error
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error al crear el horario_administrativos: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($horarios_administrativos)
    {
        $horarios_administrativos = HorarioAdministrativos::findOrFail($horarios_administrativos);
        return view('HorariosAdministrativos.show', compact('horarios_administrativos'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($periodo)
    {
        $HorariosAdministrativos = HorarioAdministrativos::findOrFail($periodo);
        return view('HorariosAdministrativos.edit', compact('HorariosAdministrativos'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $horarios_administrativos)
    {
        $HorariosAdministrativos = HorarioAdministrativos::findOrFail($horarios_administrativos);
        $validatedData = $request->validate([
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
    
        try{
            // Actualizar el horario administrativo
            $HorariosAdministrativos->update($validatedData);

            return redirect()
                ->route('HorariosAdministrativos.index')
                ->with('success', 'El horario administrativo esta actualizado exitosamente');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error al actualizar el horario administrativo: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $HorariosAdministrativos)
    {
        try {
            $HorariosAdministrativo = HorarioAdministrativos::findOrFail($HorariosAdministrativos);
            $nombre = $HorariosAdministrativo->id;
            
            $HorariosAdministrativo->delete();

            return redirect()
                ->route('HorariosAdministrativos.index')
                ->with('success', "El Horario Administrativo '$nombre' fue eliminado exitosamente");
                
        } catch (\Exception $e) {
            return redirect()
                ->route('HorariosAdministrativos.index')
                ->with('error', 'Error al eliminar el horario administrativo: ' . $e->getMessage());
        }
    }
}
