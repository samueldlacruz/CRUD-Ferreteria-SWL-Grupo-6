<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategorias = Categoria::count();
        $totalProductos = Producto::count();
        return view('dashboard', compact('totalCategorias', 'totalProductos'));
    }
}
