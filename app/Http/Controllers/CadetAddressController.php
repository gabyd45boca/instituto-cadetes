<?php

namespace App\Http\Controllers;

use App\Models\CadetAddress;
use App\Models\Cadet;
use Illuminate\Http\Request;

class CadetAddressController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('verified');
        $this->middleware('can:editar cadetes')->only('storeOrUpdate');
        $this->middleware('can:eliminar domicilio')->only('destroy');
    }

    public function storeOrUpdate(Request $request)
    {
        $validated = $request->validate([
            'cadet_id'       => 'required|exists:cadets,id',
            'address_type'   => 'required|in:Legal,Real,Alquiler',
            'street'         => 'required|string|max:255',
            'number'         => 'nullable|string|max:255',
            'floor'          => 'nullable|string|max:255',
            'apartment'      => 'nullable|string|max:255',
            'neighborhood'   => 'nullable|string|max:255',
            'locality'       => 'nullable|string|max:255',
            'department'     => 'nullable|string|max:255',
            'postal_code'    => 'nullable|string|max:255',
            'latitude'       => 'nullable|numeric',
            'longitude'      => 'nullable|numeric',
            'landlord_name'  => 'nullable|string|max:255',
            'landlord_phone' => 'nullable|string',
        ]);

        // Actualiza la dirección del cadete o la crea si no existe
        CadetAddress::create($validated);

        return redirect()->route('dashboard', ['selected' => $request->cadet_id, 'tab' => 'domicilio'])
            ->with('success', 'Domicilio actualizado correctamente.');
    }

    public function destroy(string $id)
    {
        $address = CadetAddress::findOrFail($id);
        $cadetId = $address->cadet_id;
        $address->delete();

        return redirect()->route('dashboard', ['selected' => $cadetId, 'tab' => 'domicilio'])
            ->with('success', 'Domicilio eliminado.');
    }
}