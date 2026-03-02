<?php

namespace App\Http\Requests;

use App\Models\Publicidade;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdatePublicidadeRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:150'],
            'descricao' => ['required', 'string'],
            'botao_link' => ['required', 'string', 'max:500'],
            'titulo_botao_link' => ['required', 'string', 'max:80'],
            'dt_inicio' => ['required', 'date'],
            'dt_fim' => ['required', 'date', 'after_or_equal:dt_inicio'],

            'estado_ids' => ['required', 'array', 'min:1'],
            'estado_ids.*' => ['integer', 'distinct', 'exists:cad_estado,id'],

            'imagem' => ['nullable', 'file', 'image', 'max:5120'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $estadoIds = $this->input('estado_ids', []);
            $dtInicio = $this->input('dt_inicio');
            $dtFim = $this->input('dt_fim');
            $idAtual = $this->route('publicidade')->id;

            if (!$dtInicio || !$dtFim || empty($estadoIds)) {
                return;
            }

            $conflito = Publicidade::query()
                ->where('id', '!=', $idAtual)
                ->whereNull('encerrada_em')
                ->whereDate('dt_inicio', '<=', $dtFim)
                ->whereDate('dt_fim', '>=', $dtInicio)
                ->whereHas('estados', function ($q) use ($estadoIds) {
                    $q->whereIn('cad_estado.id', $estadoIds);
                })
                ->exists();

            if ($conflito) {
                $validator->errors()->add(
                    'vigencia',
                    'Já existe publicidade ativa com período sobreposto para pelo menos um dos estados selecionados.'
                );
            }
        });
    }
}
