<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCadetRequest;
use App\Models\Cadet;
use Illuminate\Http\Request;

class CadetController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('verified');
        $this->middleware('can:ver cadetes')->only(['index', 'show']);
        $this->middleware('can:crear cadetes')->only(['create', 'store']);
        $this->middleware('can:editar cadetes')->only(['edit', 'update']);
        $this->middleware('can:eliminar cadetes')->only('destroy');
    }

    /**
     * Muestra el Dashboard principal con el listado y la ficha seleccionada.
     */
    public function index(Request $request)
    {
        $query = Cadet::query();

        // Buscador por Nombre, Apellido o DNI
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('dni', 'like', "%{$search}%");
            });
        }

        // Filtro por curso
        if ($request->filled('course')) {
            $query->where('current_course_year', $request->course);
        }

        // Obtener la lista ordenada por apellido y paginada
        $cadets = $query->orderBy('last_name')->paginate(10)->appends($request->all());

        // Relaciones exactas definidas en Cadet.php segun tus modelos
        $relations = [
            'addresses',
            'educations',
            'familyMembers',
            'medicalRecords',
            'tacticalInstructions',
            'obstacleEvaluations',
            'sanctions'
        ];

        // Obtener el cadete seleccionado para la columna central
        $selectedCadet = null;
        if ($request->filled('selected')) {
            $selectedCadet = Cadet::with($relations)->find($request->selected);
        } elseif ($cadets->isNotEmpty()) {
            $selectedCadet = Cadet::with($relations)->find($cadets->first()->id);
        }

        return view('cadets.index', compact('cadets', 'selectedCadet'));
    }

    /**
     * Muestra el formulario para dar de alta un nuevo cadete.
     */
    public function create()
    {
        abort_if(! auth()->user()->can('crear cadetes'), 403);

        return view('cadets.create');
    }

    /**
     * Guarda el nuevo cadete en la base de datos.
     */
    public function store(StoreCadetRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('cadets_photos', 'public');
        }

        // Guardar el cadete (los campos del cast del modelo se encriptan automáticamente)
        $cadet = Cadet::create($validated);

        return redirect()->route('dashboard', ['selected' => $cadet->id])
            ->with('success', 'Cadete registrado con éxito.');
    }

    /**
     * Muestra la ficha individual del cadete.
     */
    public function show(string $id)
    {
        $cadet = Cadet::with(['addresses', 'educations', 'familyMembers', 'medicalRecords', 'sanctions'])->findOrFail($id);
        return view('cadets.show', compact('cadet'));
    }

    /**
     * Muestra el formulario para editar datos del cadete.
     */
    public function edit(string $id)
    {
        $cadet = Cadet::findOrFail($id);
        return view('cadets.edit', compact('cadet'));
    }

    /**
     * Actualiza la información del cadete.
     */
    public function update(Request $request, string $id)
    {
        $cadet = Cadet::findOrFail($id);

        $validated = $request->validate([
            'first_name'          => 'required|string|max:255',
            'last_name'           => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'dni'                 => 'required|string|unique:cadets,dni,' . $cadet->id,
            'birth_date'          => 'required|date',
            'birth_place'         => 'required|string|max:255',
            'blood_type'          => 'required|string|max:10',
            'marital_status'      => 'required|in:Soltero,Casado,Divorciado,Separado,Viudo',
            'current_course_year' => 'required|in:1,2,3',
            'status'              => 'required|in:Activo,Baja,Egresado',
            'weight'              => 'required|numeric|between:30,200',
            'height'              => 'required|numeric|between:1.00,2.50',
            'physical_activity'   => 'required|in:Constante,Regular,No realiza',
            'phone_cellular'      => 'required|string',
            'phone_landline'      => 'nullable|string',
            'email'               => 'required|email',
            'illnesses_spec'      => 'nullable|string',
            'allergies_spec'      => 'nullable|string',
            'brothers_count'      => 'required|integer|min:0',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('cadets_photos', 'public');
        }

        $cadet->update($validated);

        return redirect()->route('dashboard', ['selected' => $cadet->id])
            ->with('success', 'Datos del cadete actualizados.');
    }

    /**
     * Elimina el registro del cadete.
     */
    public function destroy(string $id)
    {
        $cadet = Cadet::findOrFail($id);
        $cadet->delete();

        return redirect()->route('dashboard')->with('success', 'Cadete eliminado correctamente.');
    }
}
