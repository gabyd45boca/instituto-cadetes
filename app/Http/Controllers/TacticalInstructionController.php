<?php

namespace App\Http\Controllers;

use App\Models\TacticalInstruction;
use App\Models\Cadet;
use Illuminate\Http\Request;

class TacticalInstructionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('verified');
        $this->middleware('can:registrar tiro')->only('store');
        $this->middleware('can:eliminar instruccion policial')->only('destroy');
    }

    public function store(Request $request)
    {
        $cadet = Cadet::findOrFail($request->cadet_id);

        $validated = $request->validate([
            'cadet_id'            => 'required|exists:cadets,id',
            'course_year'         => 'required|string|max:50', // <--- Validación de Año de Curso
            'instruction_type'    => 'required|in:Teoria,Practica',
            'date'                => 'required|date',
            'commission'          => 'required|string|max:255',
            'weapon_type'         => 'required|string|max:255',
            'instructor_name'     => 'required|string|max:255',
            
            // Métricas y detalles
            'cartridges_count'    => 'nullable|integer|min:0',
            'shooting_position'   => 'nullable|string|max:255',
            'draw_technique'      => 'nullable|string|max:255',
            'clearing_technique'  => 'nullable|string|max:255',
            'shots_fired_detail'  => 'nullable|string',
            'polygon_location'    => 'nullable|string|max:255',
            'equipment_detail'    => 'nullable|string|max:255',
        ]);

        // Mapeo de checkboxes
        $validated['safety_measures_ok'] = $request->has('safety_measures_ok');
        $validated['magazine_change']    = $request->has('magazine_change');
        $validated['double_tap']         = $request->has('double_tap');
        $validated['night_shoot']        = $request->has('night_shoot');
        $validated['displacement']       = $request->has('displacement');
        $validated['legal_framework_ok'] = $request->has('legal_framework_ok');

        TacticalInstruction::create($validated);

        return redirect()->route('dashboard', ['selected' => $request->cadet_id, 'tab' => 'tactica'])
            ->with('success', 'Registro de Instrucción Policial guardado correctamente.');
    }

    public function destroy(string $id)
    {
        $instruction = TacticalInstruction::findOrFail($id);
        $cadetId = $instruction->cadet_id;
        $instruction->delete();

        return redirect()->route('dashboard', ['selected' => $cadetId, 'tab' => 'tactica'])
            ->with('success', 'Registro eliminado correctamente.');
    }
}