@extends('layouts.app')

@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-tags me-2"></i>Categorías</h2>
</div>

<div class="row">
    {{-- Formulario agregar categoría --}}
    <div class="col-md-4 mb-4">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Nueva Categoría</h5>
            <form action="{{ route('categorias.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-bold">Nombre</label>
                    <input type="text" name="nombre" class="form-control"
                        placeholder="Ej: Comida, Limpieza..."
                        value="{{ old('nombre') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Color</label>
                    <div class="d-flex gap-2 align-items-center">
                        <input type="color" name="color" class="form-control form-control-color"
                            value="{{ old('color', '#0d6efd') }}">
                        <small class="text-muted">Elige un color para identificarla</small>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-plus-circle me-1"></i> Crear Categoría
                </button>
            </form>
        </div>
    </div>

    {{-- Lista de categorías --}}
    <div class="col-md-8">
        @if($categorias->isEmpty())
        <div class="card p-5 text-center">
            <i class="bi bi-tags text-muted" style="font-size: 3rem;"></i>
            <h4 class="mt-3 text-muted">No hay categorías aún</h4>
            <p class="text-muted">Crea una categoría para organizar tus productos</p>
        </div>
        @else
        <div class="row">
            @foreach($categorias as $categoria)
            <div class="col-md-6 mb-3">
                <div class="card p-3 d-flex flex-row align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width: 40px; height: 40px; border-radius: 50%;
                                                background-color: {{ $categoria->color }}">
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">{{ $categoria->nombre }}</h6>
                            <small class="text-muted">
                                {{ $categoria->productos->count() }} productos
                            </small>
                        </div>
                    </div>

                    <form action="{{ route('categorias.destroy', $categoria) }}"
                        method="POST"
                        onsubmit="return confirm('¿Eliminar esta categoría?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

@endsection