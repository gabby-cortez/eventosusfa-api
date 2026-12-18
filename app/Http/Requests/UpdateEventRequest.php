<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
{
    // La API aún no tiene usuarios, así que cualquiera puede editar eventos.
    public function authorize(): bool
    {
        return true;
    }

    // "sometimes" valida un campo solo si viene en la petición.
    // Así se puede cambiar un solo campo, pero si se envía, debe ser válido.
    // Si alguna regla falla, Laravel responde 422 y no guarda nada.
    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'min:4', 'max:120'],
            'description' => ['sometimes', 'required', 'string', 'max:2000'],
            'starts_at' => ['sometimes', 'required', 'date'],
            'venue' => ['sometimes', 'required', 'string', 'max:160'],
            'capacity' => ['sometimes', 'required', 'integer', 'min:1', 'max:10000'],
            'status' => ['sometimes', 'required', 'in:draft,published,cancelled'],
        ];
    }
}
