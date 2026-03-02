<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePublicidadeRequest;
use App\Http\Requests\UpdatePublicidadeRequest;
use App\Models\Publicidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicidadeController extends Controller
{
    public function index(Request $request)
    {
        $q = Publicidade::query()->with('estados:id,descricao,sigla');

        if ($request->filled('titulo')) {
            $titulo = $request->string('titulo')->toString();
            $q->where('titulo', 'ILIKE', "%{$titulo}%");
        }

        if ($request->filled('estado_id')) {
            $estadoId = (int) $request->input('estado_id');
            $q->whereHas('estados', fn($s) => $s->where('cad_estado.id', $estadoId));
        }

        if ($request->filled('vigente_em')) {
            $data = $request->input('vigente_em');
            $q->whereDate('dt_inicio', '<=', $data)
              ->whereDate('dt_fim', '>=', $data)
              ->whereNull('encerrada_em');
        }

        if ($request->boolean('ativas')) {
            $q->whereNull('encerrada_em');
        }

        $paginator = $q->orderByDesc('id')->paginate(10);

        $items = collect($paginator->items())->map(function ($pub) {
            return $this->formatPublicidade($pub);
        })->all();

        return response()->json([
            'data' => $items,
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
        ]);
    }

    public function store(StorePublicidadeRequest $request)
    {
        $data = $request->validated();

        $path = $request->file('imagem')->store('publicidades', 'public');
        $data['imagem'] = $path;

        $pub = Publicidade::create($data);
        $pub->estados()->sync($data['estado_ids']);

        return response()->json($this->formatPublicidade($pub->fresh('estados')), 201);
    }

    public function show(Publicidade $publicidade)
    {
        $publicidade->load('estados:id,descricao,sigla');
        return $this->formatPublicidade($publicidade);
    }

    public function update(UpdatePublicidadeRequest $request, Publicidade $publicidade)
    {
        $data = $request->validated();

        if ($request->hasFile('imagem')) {
            // apaga imagem anterior (opcional)
            if ($publicidade->imagem) {
                Storage::disk('public')->delete($publicidade->imagem);
            }
            $data['imagem'] = $request->file('imagem')->store('publicidades', 'public');
        } else {
            unset($data['imagem']);
        }

        $publicidade->update($data);
        $publicidade->estados()->sync($data['estado_ids']);

        return $this->formatPublicidade($publicidade->fresh('estados'));
    }

    public function destroy(Publicidade $publicidade)
    {
        // não vamos apagar, vamos "encerrar"
        $publicidade->encerrada_em = now();
        $publicidade->save();

        return response()->noContent();
    }

    public function encerrar(Publicidade $publicidade)
    {
        $publicidade->encerrada_em = now();
        $publicidade->save();

        return response()->json($this->formatPublicidade($publicidade->fresh('estados')));
    }

    private function formatPublicidade(Publicidade $pub): array
    {
        return [
            'id' => $pub->id,
            'titulo' => $pub->titulo,
            'descricao' => $pub->descricao,
            'botao_link' => $pub->botao_link,
            'titulo_botao_link' => $pub->titulo_botao_link,
            'dt_inicio' => optional($pub->dt_inicio)->format('Y-m-d'),
            'dt_fim' => optional($pub->dt_fim)->format('Y-m-d'),
            'encerrada_em' => $pub->encerrada_em?->toISOString(),
            'imagem' => $pub->imagem,
            'imagem_url' => $pub->imagem ? url("/storage/{$pub->imagem}") : null,
            'estados' => $pub->estados->map(fn($e) => [
                'id' => $e->id,
                'descricao' => $e->descricao,
                'sigla' => $e->sigla,
            ])->values(),
        ];
    }
}
