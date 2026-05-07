@extends('layouts.app')

@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title mb-0">
        <i class="bi bi-box-seam me-2"></i>Mi Inventario
    </h2>
    <a href="{{ route('productos.create') }}" class="btn btn-rosa px-4">
        <i class="bi bi-plus-circle me-1"></i> Agregar Producto
    </a>
</div>

{{-- Tarjetas resumen --}}
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="stat-card stat-rosa">
            <i class="bi bi-box-seam" style="font-size: 2rem; opacity: 0.8;"></i>
            <h1 class="fw-bold mt-2 mb-0">{{ $totalProductos }}</h1>
            <p class="mb-0 mt-1" style="opacity: 0.9;">Total de productos</p>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="stat-card stat-azul">
            <i class="bi bi-exclamation-triangle" style="font-size: 2rem; opacity: 0.8;"></i>
            <h1 class="fw-bold mt-2 mb-0">{{ $productosBajos }}</h1>
            <p class="mb-0 mt-1" style="opacity: 0.9;">Productos por comprar</p>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="stat-card stat-verde d-flex flex-column align-items-center justify-content-center"
            style="cursor: pointer;" onclick="window.location='{{ route('compras.index') }}'">
            <i class="bi bi-cart3" style="font-size: 2rem; opacity: 0.8;"></i>
            <p class="mb-0 mt-2 fw-bold">Ver Lista de Compras</p>
            <small style="opacity: 0.8;">Click aquí</small>
        </div>
    </div>
</div>

{{-- Lista de productos --}}
@if($productos->isEmpty())
<div class="card p-5 text-center">
    <i class="bi bi-box text-muted" style="font-size: 4rem;"></i>
    <h4 class="mt-3 text-muted">No hay productos aún</h4>
    <p class="text-muted">¡Empieza agregando tu primer producto!</p>
    <div class="text-center">
        <a href="{{ route('productos.create') }}" class="btn btn-rosa px-4">
            <i class="bi bi-plus-circle me-1"></i> Agregar primer producto
        </a>
    </div>
</div>
@else
<div class="row">
    @foreach($productos as $producto)
    <div class="col-md-4 mb-4">
        <div class="card h-100 {{ $producto->necesitaCompra() ? 'stock-bajo' : 'stock-ok' }}">

            {{-- Imagen --}}
            @if($producto->imagen)
            <img src="{{ asset('storage/' . $producto->imagen) }}"
                class="card-img-top"
                style="height: 180px; object-fit: cover;
                                        border-radius: 16px 16px 0 0;">
            @else
            <div class="d-flex align-items-center justify-content-center"
                style="height: 160px; border-radius: 16px 16px 0 0;
                                        background: linear-gradient(135deg, #ffd6e7, #e8eaf6);">
                <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
            </div>
            @endif

            <div class="card-body">
                {{-- Categoría --}}
                <span class="badge badge-categoria mb-2"
                    style="background-color: {{ $producto->categoria->color }}">
                    {{ $producto->categoria->nombre }}
                </span>

                {{-- Stock badge --}}
                @if($producto->necesitaCompra())
                <span class="badge bg-danger float-end">
                    <i class="bi bi-exclamation-circle me-1"></i>Stock bajo
                </span>
                @else
                <span class="badge bg-success float-end">
                    <i class="bi bi-check-circle me-1"></i>OK
                </span>
                @endif

                {{-- Nombre --}}
                <h5 class="fw-bold mt-1">{{ $producto->nombre }}</h5>

                {{-- Cantidad --}}
                <div class="d-flex align-items-baseline gap-2 mb-1">
                    <span class="fs-3 fw-bold
                                    {{ $producto->necesitaCompra() ? 'text-danger' : 'text-success' }}">
                        {{ $producto->cantidad }}
                    </span>
                    <span class="text-muted">{{ $producto->unidad }}</span>
                </div>

                <p class="text-muted small mb-3">
                    <i class="bi bi-arrow-down-circle me-1"></i>
                    Mínimo: <strong>{{ $producto->stock_minimo }}</strong> {{ $producto->unidad }}
                </p>

                {{-- Alerta compra --}}
                @if($producto->necesitaCompra())
                <div class="alert alert-danger py-2 px-3 small mb-3 rounded-3">
                    <i class="bi bi-cart-plus me-1"></i>
                    Comprar: <strong>{{ $producto->cantidadFaltante() }} {{ $producto->unidad }}</strong>
                </div>
                @endif

                {{-- Restar cantidad --}}
                <form action="{{ route('productos.restar', $producto) }}"
                    method="POST" class="d-flex gap-2 mb-3">
                    @csrf
                    <input type="number" name="cantidad_restar"
                        class="form-control form-control-sm input-restar"
                        placeholder="Cantidad a usar"
                        step="0.01" min="0.01" required>
                    <button type="submit" class="btn btn-warning btn-sm px-3"
                        style="border-radius: 10px;" title="Restar cantidad">
                        <i class="bi bi-dash-circle"></i>
                    </button>
                </form>

                {{-- Botones --}}
                <div class="d-flex gap-2">
                    <a href="{{ route('productos.edit', $producto) }}"
                        class="btn btn-azul btn-sm flex-fill">
                        <i class="bi bi-pencil me-1"></i> Editar
                    </a>
                    <form action="{{ route('productos.destroy', $producto) }}"
                        method="POST"
                        onsubmit="return confirm('¿Eliminar este producto?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="btn btn-outline-danger btn-sm"
                            style="border-radius: 10px;">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

@endsection