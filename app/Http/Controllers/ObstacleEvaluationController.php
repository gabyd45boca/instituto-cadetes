<?php

namespace App\Http\Controllers;

use App\Models\ObstacleEvaluation;
use App\Models\Cadet;
use Illuminate\Http\Request;

class ObstacleEvaluationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('verified');
        $this->middleware('can:registrar obstaculos')->only('store');
        $this->middleware('can:eliminar evaluacion pista')->only('destroy');
    }

    public function store(Request $request)
    {
        $cadet = Cadet::findOrFail($request->cadet_id);

        $validated = $request->validate([
            'cadet_id'      => 'required|exists:cadets,id',
            'date'          => 'required|date',
            'course_year'   => 'required|in:1,2,3',
            'commission'    => 'required|string|max:255',
            'obstacle_name' => 'required|string|max:255',
            'technique'     => 'nullable|string|max:255',
            'time_record'   => 'nullable|string|max:255',
            'diagnosis'     => 'nullable|string',
        ]);

        ObstacleEvaluation::create($validated);

        return redirect()->route('dashboard', ['selected' => $request->cadet_id, 'tab' => 'pista'])
            ->with('success', 'Evaluación de pista registrada correctamente.');
    }

    public function destroy(string $id)
    {
        $evaluation = ObstacleEvaluation::findOrFail($id);
        $cadetId = $evaluation->cadet_id;
        $evaluation->delete();

        return redirect()->route('dashboard', ['selected' => $cadetId, 'tab' => 'pista'])
            ->with('success', 'Registro de pista eliminado.');
    }
}