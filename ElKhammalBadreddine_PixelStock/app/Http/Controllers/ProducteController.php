<?php

namespace App\Http\Controllers;

use App\Models\Producte;
use App\Models\Plataforma;

class ProducteController extends Controller
{
    public function index()
    {
        $productes = Producte::orderBy('nom')->get();

        return view('productes.index', compact('productes'));
    }

    public function perPlataforma(Plataforma $plataforma)
    {
        $productes = Producte::where('plataforma', $plataforma->value)
            ->orderBy('nom')
            ->get();

        return view('productes.index', compact('productes', 'plataforma'));
    }
}
