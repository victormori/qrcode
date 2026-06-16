<?php

namespace App\Http\Controllers;

use App\Models\Leitura;
use Illuminate\Http\Request;

class LeituraController extends Controller
{
    public function store(Request $request)
    {
        $leitura = Leitura::create([
            'conteudo' => $request->conteudo
        ]);

        return response()->json([
            'success' => true,
            'data' => $leitura
        ]);
    }
}
