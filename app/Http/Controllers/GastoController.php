<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GastoController extends Controller
{
    public function index()
    {
        $gastos = session()->get('gastos', []);
        $total = array_sum(array_column($gastos, 'monto'));

        return view('gastos', compact('gastos', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'descripcion' => 'required',
            'monto' => 'required|numeric'
        ]);

        $gastos = session()->get('gastos', []);

        $gastos[] = [
            'descripcion' => $request->descripcion,
            'monto' => $request->monto
        ];

        session()->put('gastos', $gastos);

        return redirect('/gastos');
    }
}