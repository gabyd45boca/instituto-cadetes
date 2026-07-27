<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCadetRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Solo usuarios con permisos de escritura pueden enviar este formulario
        return $this->user()->can('crear cadetes');
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'dni' => 'required|string|unique:cadets,dni|max:20',
            'birth_date' => 'required|date|before:today',
            'birth_place' => 'required|string|max:250',
            'blood_type' => 'required|string|max:10',
            'marital_status' => 'required|in:Soltero,Casado,Divorciado,Separado,Viudo',
            'current_course_year' => 'required|in:1,2,3',
            'weight' => 'required|numeric|between:30,200',
            'height' => 'required|numeric|between:1.00,2.50',
            'physical_activity' => 'required|in:Constante,Regular,No realiza',
            
            // Datos de contacto (Se validan aquí y luego el modelo los encriptará)
            'phone_cellular' => 'required|string|max:50',
            'phone_landline' => 'nullable|string|max:50',
            'email' => 'required|email|max:150',
        ];
    }
}