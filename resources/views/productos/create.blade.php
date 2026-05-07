@extends('layouts.app')

@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-plus-circle me-2"></i>Agregar Producto</h2>
    <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Volver
    </a>
</div>

<div class="card p-4">
    <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Nombre del producto</label>
                <input type="text" name="nombre" class="form-control"
                    placeholder="Ej: Arroz, Jabón, Aceite..."
                    value="{{ old('nombre') }}" required>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">Unidad de medida</label>
                <select name="unidad" class="form-select" required>
                    <option value="">Seleccionar...</option>
                    <option value="unidades" {{ old('unidad') == 'unidades' ? 'selected' : '' }}>Unidades</option>
                    <option value="lbs" {{ old('unidad') == 'lbs' ? 'selected' : '' }}>Libras (lbs)</option>
                    <option value="kg" {{ old('unidad') == 'kg' ? 'selected' : '' }}>Kilogramos (kg)</option>
                    <option value="litros" {{ old('unidad') == 'litros' ? 'selected' : '' }}>Litros</option>
                    <option value="ml" {{ old('unidad') == 'ml' ? 'selected' : '' }}>Mililitros (ml)</option>
                    <option value="bolsas" {{ old('unidad') == 'bolsas' ? 'selected' : '' }}>Bolsas</option>
                    <option value="cajas" {{ old('unidad') == 'cajas' ? 'selected' : '' }}>Cajas</option>
                    <option value="paquetes" {{ old('unidad') == 'paquetes' ? 'selected' : '' }}>Paquetes</option>
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label fw-bold">Categoría</label>
                <select name="categoria_id" class="form-select" required>
                    <option value="">Seleccionar...</option>
                    @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}"
                        {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                        {{ $categoria->nombre }}
                    </option>
                    @endforeach
                </select>
                @if($categorias->isEmpty())
                <small class="text-danger">
                    No hay categorías. <a href="{{ route('categorias.index') }}">Crea una primero</a>
                </small>
                @endif
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Cantidad actual</label>
                <input type="number" name="cantidad" class="form-control"
                    placeholder="0" step="0.01" min="0"
                    value="{{ old('cantidad') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Stock mínimo
                    <small class="text-muted fw-normal">(cuando baje de aquí, pasa a lista de compras)</small>
                </label>
                <input type="number" name="stock_minimo" class="form-control"
                    placeholder="0" step="0.01" min="0"
                    value="{{ old('stock_minimo') }}" required>
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold">Imagen del producto (opcional)</label>
                <input type="file" name="imagen" class="form-control" accept="image/*">
            </div>
        </div>

        <div class="d-flex gap-2 mt-2">
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-1"></i> Guardar producto
            </button>
            <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">
                Cancelar
            </a>
        </div>

    </form>
</div>

@endsection