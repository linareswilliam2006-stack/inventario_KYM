@extends('layouts.app')

@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-pencil me-2"></i>Editar Producto</h2>
    <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Volver
    </a>
</div>

<div class="card p-4">
    <form action="{{ route('productos.update', $producto) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Nombre del producto</label>
                <input type="text" name="nombre" class="form-control"
                    value="{{ old('nombre', $producto->nombre) }}" required>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">Unidad de medida</label>
                <select name="unidad" class="form-select" required>
                    <option value="">Seleccionar...</option>
                    @foreach(['unidades','lbs','kg','litros','ml','bolsas','cajas','paquetes'] as $unidad)
                    <option value="{{ $unidad }}"
                        {{ old('unidad', $producto->unidad) == $unidad ? 'selected' : '' }}>
                        {{ ucfirst($unidad) }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">Categoría</label>
                <select name="categoria_id" class="form-select" required>
                    <option value="">Seleccionar...</option>
                    @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}"
                        {{ old('categoria_id', $producto->categoria_id) == $categoria->id ? 'selected' : '' }}>
                        {{ $categoria->nombre }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Cantidad actual</label>
                <input type="number" name="cantidad" class="form-control"
                    step="0.01" min="0"
                    value="{{ old('cantidad', $producto->cantidad) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Stock mínimo</label>
                <input type="number" name="stock_minimo" class="form-control"
                    step="0.01" min="0"
                    value="{{ old('stock_minimo', $producto->stock_minimo) }}" required>
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold">Imagen del producto</label>

                @if($producto->imagen)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $producto->imagen) }}"
                        style="height: 120px; object-fit: cover; border-radius: 8px;">
                    <small class="text-muted d-block mt-1">Imagen actual</small>
                </div>
                @endif

                <input type="file" name="imagen" class="form-control" accept="image/*">
                <small class="text-muted">Deja vacío para mantener la imagen actual</small>
            </div>
        </div>

        <div class="d-flex gap-2 mt-2">
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-1"></i> Actualizar producto
            </button>
            <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">
                Cancelar
            </a>
        </div>

    </form>
</div>

@endsection