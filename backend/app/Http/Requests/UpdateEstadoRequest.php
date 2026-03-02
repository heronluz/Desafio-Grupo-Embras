<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEstadoRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $estadoId = (int) $this->route('estado')->id;

        return [
            'descricao' => ['required', 'string', 'max:80'],
            'sigla' => [
                'required',
                'string',
                'size:2',
                Rule::unique('cad_estado', 'sigla')->ignore($estadoId),
            ],
        ];
    }
}
