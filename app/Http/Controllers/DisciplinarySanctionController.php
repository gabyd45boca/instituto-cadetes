<?php

namespace App\Http\Controllers;

use App\Models\DisciplinarySanction;
use App\Models\Cadet;
use Illuminate\Http\Request;

class DisciplinarySanctionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('verified');
        $this->middleware('can:registrar sanciones')->only('store');
        $this->middleware('can:eliminar sancion')->only('destroy');
    }

    public function store(Request $request)
    {
        $cadet = Cadet::findOrFail($request->cadet_id);

        $validated = $request->validate([
            'cadet_id'    => 'required|exists:cadets,id',
            'date'        => 'required|date',
            'article'     => 'required|string|max:255',
            'infraction'  => 'required|string',
            'sanction'    => 'required|string|max:255',
            'description' => 'required|string',
            'tribunal'    => 'nullable|string|max:255',
        ]);

        $validated['course_year'] = $cadet->current_course_year ?? '1';

        DisciplinarySanction::create($validated);

        return redirect()->route('dashboard', ['selected' => $request->cadet_id, 'tab' => 'sanciones'])
            ->with('success', 'Sanción disciplinaria registrada correctamente.');
    }

    public function destroy(string $id)
    {
        $sanction = DisciplinarySanction::findOrFail($id);
        $cadetId = $sanction->cadet_id;
        $sanction->delete();

        return redirect()->route('dashboard', ['selected' => $cadetId, 'tab' => 'sanciones'])
            ->with('success', 'Sanción eliminada.');
    }
}