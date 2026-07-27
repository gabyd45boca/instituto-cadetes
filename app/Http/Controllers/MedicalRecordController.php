<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Cadet;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('verified');
        $this->middleware('can:registrar novedad medica')->only('store');
        $this->middleware('can:eliminar registro medico')->only('destroy');
    }

    public function store(Request $request)
    {
        $cadet = Cadet::findOrFail($request->cadet_id);

        $validated = $request->validate([
            'cadet_id'             => 'required|exists:cadets,id',
            'record_type'          => 'required|in:Novedad,Derivacion',
            'date'                 => 'required|date',
            'diagnosis'            => 'required|string',
            'treatment'            => 'nullable|string',
            'days_off'             => 'nullable|integer|min:0',
            'medic_name'           => 'required|string|max:255',
            'observations'         => 'nullable|string',
            'referred_to'          => 'nullable|string|max:255',
            'appointment_datetime' => 'nullable|date',
            'has_certificate'      => 'nullable|boolean',
        ]);

        // Asignamos automáticamente el año que cursa el cadete al enfermarse
        $validated['course_year'] = $cadet->current_course_year ?? '1';
        $validated['has_certificate'] = $request->has('has_certificate');

        MedicalRecord::create($validated);

        return redirect()->route('dashboard', ['selected' => $request->cadet_id, 'tab' => 'sanidad'])
            ->with('success', 'Registro médico agregado exitosamente.');
    }

    public function destroy(string $id)
    {
        $record = MedicalRecord::findOrFail($id);
        $cadetId = $record->cadet_id;
        $record->delete();

        return redirect()->route('dashboard', ['selected' => $cadetId, 'tab' => 'sanidad'])
            ->with('success', 'Registro médico eliminado.');
    }
}