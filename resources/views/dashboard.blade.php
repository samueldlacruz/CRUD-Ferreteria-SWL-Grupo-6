@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <h2>Panel principal</h2>
            <p class="text-muted">Bienvenido al sistema de gestión de la ferretería.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card text-bg-primary h-100">
                <div class="card-body d-flex flex-column align-items-center justify-content-center py-5">
                    <h5 class="card-title">Categorías</h5>
                    <p class="display-6 fw-bold">{{ $totalCategorias ?? 0 }}</p>
                    <a href="{{ route('categorias.index') }}" class="btn btn-light mt-2">Gestionar</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-bg-success h-100">
                <div class="card-body d-flex flex-column align-items-center justify-content-center py-5">
                    <h5 class="card-title">Productos</h5>
                    <p class="display-6 fw-bold">{{ $totalProductos ?? 0 }}</p>
                    <a href="{{ route('productos.index') }}" class="btn btn-light mt-2">Gestionar</a>
                </div>
            </div>
        </div>
    </div>
@endsection
