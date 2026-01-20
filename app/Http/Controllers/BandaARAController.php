<?php

namespace App\Http\Controllers;

use App\Models\BandaARA;
use Illuminate\Http\Request;

class BandaARAController extends Controller
{
    public function index()
    {
        // Recuperamos todas las bandas
        $bandas = BandaARA::all();
        // Retornamos la vista pasando los datos
        return view('bandas.index', compact('bandas'));
    }
}
