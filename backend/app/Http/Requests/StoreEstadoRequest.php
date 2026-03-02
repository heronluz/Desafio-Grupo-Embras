<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEstadoRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'descricao' => ['required', 'string', 'max:80'],
            'sigla' => ['required', 'string', 'size:2', 'unique:cad_estado,sigla'],
        ];
    }
}
