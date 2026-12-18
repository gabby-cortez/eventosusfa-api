<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    // La API aún no tiene usuarios, así que cualquiera puede crear eventos.
    public function authorize(): bool
    {
        return true;
    }

    // Reglas que se revisan antes de entrar al controlador.
    // Si alguna falla, Laravel responde 422 y no guarda nada.
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:4', 'max:120'],
            'description' => ['required', 'string', 'max:2000'],
            'starts_at' => ['required', 'date'],
            'venue' => ['required', 'string', 'max:160'],
            'capacity' => ['required', 'integer', 'min:1', 'max:10000'],
            'status' => ['required', 'in:draft,published,cancelled'],
        ];
    }
}
