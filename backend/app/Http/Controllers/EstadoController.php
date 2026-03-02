<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEstadoRequest;
use App\Models\Estado;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateEstadoRequest;

class EstadoController extends Controller
{
    public function index()
    {
        return Estado::query()
            ->orderBy('sigla')
            ->get();
    }

    public function store(StoreEstadoRequest $request)
    {
        $estado = Estado::create($request->validated());
        return response()->json($estado, 201);
    }

    public function show(Estado $estado)
    {
        return $estado;
    }

    public function update(UpdateEstadoRequest $request, Estado $estado)
{
    $estado->update($request->validated());
    return $estado;
}

    public function destroy(Estado $estado)
    {
        $estado->delete();
        return response()->noContent();
    }
}
