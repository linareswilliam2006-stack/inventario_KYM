@extends('layouts.app')

@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-cart3 me-2"></i>Lista de Compras</h2>
    <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Volver al inventario
    </a>
</div>

@if($productos->isEmpty())
<div class="card p-5 text-center">
    <i class="bi bi-emoji-smile text-success" style="font-size: 4rem;"></i>
    <h3 class="mt-3 text-success fw-bold">¡Todo está bien!</h3>
    <p class="text-muted">No necesitas comprar nada por ahora.</p>
    <a href="{{ route('productos.index') }}" class="btn btn-primary mt-2">
        Ver inventario
    </a>
</div>
@else
{{-- Resumen --}}
<div class="alert alert-warning d-flex align-items-center mb-4">
    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
    <span>Tienes <strong>{{ $productos->count() }}</strong>
        producto(s) que necesitan comprarse.</span>
</div>

{{-- Lista --}}
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Cantidad actual</th>
                    <th>Stock mínimo</th>
                    <th>Cantidad a comprar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($productos as $producto)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($producto->imagen)
                            <img src="{{ asset('storage/' . $producto->imagen) }}"
                                style="width: 45px; height: 45px;
                                                        object-fit: cover; border-radius: 8px;">
                            @else
                            <div class="d-flex align-items-center justify-content-center bg-light"
                                style="width: 45px; height: 45px; border-radius: 8px;">
                                <i class="bi bi-image text-muted"></i>
                            </div>
                            @endif
                            <span class="fw-bold">{{ $producto->nombre }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge"
                            style="background-color: {{ $producto->categoria->color }}">
                            {{ $producto->categoria->nombre }}
                        </span>
                    </td>
                    <td>
                        <span class="text-danger fw-bold">
                            {{ $producto->cantidad }} {{ $producto->unidad }}
                        </span>
                    </td>
                    <td>
                        {{ $producto->stock_minimo }} {{ $producto->unidad }}
                    </td>
                    <td>
                        <span class="badge bg-danger fs-6">
                            {{ $producto->cantidadFaltante() }} {{ $producto->unidad }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Botón imprimir --}}
<div class="mt-3 text-end">
    <button onclick="window.print()" class="btn btn-outline-secondary">
        <i class="bi bi-printer me-1"></i> Imprimir lista
    </button>
</div>

@endif

@endsection