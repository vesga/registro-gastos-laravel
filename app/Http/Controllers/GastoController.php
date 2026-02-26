<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GastoController extends Controller
{
    // Mostrar gastos
    public function index()
    {
        $gastos = session()->get('gastos', []);

        // Asegurar que todos tengan monto numérico
        $total = array_sum(array_map(function ($gasto) {
            return isset($gasto['monto']) ? (float)$gasto['monto'] : 0;
        }, $gastos));

        return view('gastos', compact('gastos', 'total'));
    }

    // Guardar nuevo gasto
    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0'
        ]);

        $gastos = session()->get('gastos', []);

        // Obtener IDs existentes de forma segura
        $ids = array_filter(array_column($gastos, 'id'));
        $id = !empty($ids) ? max($ids) + 1 : 1;

        $gastos[] = [
            'id' => $id,
            'descripcion' => $request->descripcion,
            'monto' => (float)$request->monto
        ];

        session()->put('gastos', $gastos);

        return redirect()->route('gastos.index');
    }

    // Eliminar gasto
    public function destroy($id)
    {
        $gastos = session()->get('gastos', []);

        $gastos = array_filter($gastos, function ($gasto) use ($id) {
            return isset($gasto['id']) && $gasto['id'] != $id;
        });

        session()->put('gastos', array_values($gastos));

        return redirect()->route('gastos.index');
    }
}