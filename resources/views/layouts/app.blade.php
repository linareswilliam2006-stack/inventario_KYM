<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario KYM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --rosa: #ff6b9d;
            --rosa-claro: #ffd6e7;
            --rosa-oscuro: #c9185b;
            --azul: #1a237e;
            --azul-medio: #3949ab;
            --gris-claro: #f8f9fa;
        }

        body {
            background: linear-gradient(135deg, #ffd6e7 0%, #e8eaf6 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Navbar */
        .navbar-custom {
            background: linear-gradient(90deg, var(--rosa-oscuro), var(--azul));
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .navbar-brand-text {
            font-size: 1.4rem;
            font-weight: 800;
            color: white;
            letter-spacing: 1px;
        }

        /* Sidebar */
        .sidebar {
            background: white;
            min-height: 100vh;
            border-right: 3px solid var(--rosa-claro);
            padding-top: 25px;
            box-shadow: 2px 0 10px rgba(255, 107, 157, 0.1);
        }

        .sidebar-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #999;
            padding: 0 15px;
            margin-bottom: 5px;
        }

        .sidebar .nav-link {
            color: #555;
            border-radius: 10px;
            margin: 3px 8px;
            padding: 10px 15px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .sidebar .nav-link:hover {
            background: var(--rosa-claro);
            color: var(--rosa-oscuro);
            transform: translateX(5px);
        }

        .sidebar .nav-link.active {
            background: linear-gradient(90deg, var(--rosa), var(--rosa-oscuro));
            color: white;
            box-shadow: 0 4px 10px rgba(201, 24, 91, 0.3);
        }

        .sidebar .nav-link.active-blue {
            background: linear-gradient(90deg, var(--azul-medio), var(--azul));
            color: white;
            box-shadow: 0 4px 10px rgba(26, 35, 126, 0.3);
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .card-rosa {
            border-top: 4px solid var(--rosa);
        }

        .card-azul {
            border-top: 4px solid var(--azul-medio);
        }

        .stock-bajo {
            border-left: 5px solid #dc3545 !important;
        }

        .stock-ok {
            border-left: 5px solid #28a745 !important;
        }

        /* Botones */
        .btn-rosa {
            background: linear-gradient(90deg, var(--rosa), var(--rosa-oscuro));
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-rosa:hover {
            background: linear-gradient(90deg, var(--rosa-oscuro), var(--rosa));
            color: white;
            transform: scale(1.02);
        }

        .btn-azul {
            background: linear-gradient(90deg, var(--azul-medio), var(--azul));
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-azul:hover {
            background: linear-gradient(90deg, var(--azul), var(--azul-medio));
            color: white;
            transform: scale(1.02);
        }

        /* Stats cards */
        .stat-card {
            border-radius: 16px;
            padding: 20px;
            color: white;
            text-align: center;
        }

        .stat-rosa {
            background: linear-gradient(135deg, var(--rosa), var(--rosa-oscuro));
            box-shadow: 0 6px 20px rgba(255, 107, 157, 0.4);
        }

        .stat-azul {
            background: linear-gradient(135deg, var(--azul-medio), var(--azul));
            box-shadow: 0 6px 20px rgba(26, 35, 126, 0.4);
        }

        .stat-verde {
            background: linear-gradient(135deg, #43a047, #1b5e20);
            box-shadow: 0 6px 20px rgba(67, 160, 71, 0.4);
        }

        /* Alertas */
        .alert-custom {
            border-radius: 12px;
            border: none;
            font-weight: 500;
        }

        /* Títulos */
        .page-title {
            font-weight: 800;
            background: linear-gradient(90deg, var(--rosa-oscuro), var(--azul));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Badge categoría */
        .badge-categoria {
            border-radius: 20px;
            padding: 5px 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Input restar */
        .input-restar {
            border-radius: 10px;
            border: 2px solid var(--rosa-claro);
        }

        .input-restar:focus {
            border-color: var(--rosa);
            box-shadow: 0 0 0 0.2rem rgba(255, 107, 157, 0.25);
        }

        /* Divider sidebar */
        .sidebar-divider {
            border-color: var(--rosa-claro);
            margin: 10px 15px;
        }

        /* Footer */
        .footer-sidebar {
            position: absolute;
            bottom: 20px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 0.75rem;
            color: #bbb;
        }
    </style>
</head>

<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-custom px-4 py-2">
        <div class="d-flex align-items-center gap-2">
            <span style="font-size: 1.8rem;">🏠</span>
            <span class="navbar-brand-text">Inventario KYM</span>
            <span class="badge ms-2"
                style="background: rgba(255,255,255,0.2); font-size: 0.7rem;">
                QUIERO MI IPHONE 17 PRO MAX DE 2TB
            </span>
        </div>
        <div class="d-flex gap-2">
            <span class="text-white-50 small align-self-center">
                <i class="bi bi-heart-fill text-danger"></i> QUIERO MIS FREAKY DOGS
            </span>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            {{-- Sidebar --}}
            <div class="col-md-2 sidebar d-none d-md-block position-relative">

                <p class="sidebar-title">📦 Inventario</p>
                <ul class="nav flex-column mb-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('productos.index') ? 'active' : '' }}"
                            href="{{ route('productos.index') }}">
                            <i class="bi bi-box-seam me-2"></i> Ver Inventario
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('productos.create') ? 'active' : '' }}"
                            href="{{ route('productos.create') }}">
                            <i class="bi bi-plus-circle me-2"></i> Agregar Producto
                        </a>
                    </li>
                </ul>

                <hr class="sidebar-divider">
                <p class="sidebar-title">🛒 Compras</p>
                <ul class="nav flex-column mb-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('compras.*') ? 'active-blue active' : '' }}"
                            href="{{ route('compras.index') }}">
                            <i class="bi bi-cart3 me-2"></i> Lista de Compras
                        </a>
                    </li>
                </ul>

                <hr class="sidebar-divider">
                <p class="sidebar-title">⚙️ Configuración</p>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('categorias.*') ? 'active' : '' }}"
                            href="{{ route('categorias.index') }}">
                            <i class="bi bi-tags me-2"></i> Categorías
                        </a>
                    </li>
                </ul>

                <div class="footer-sidebar">
                    <i class="bi bi-heart-fill text-danger"></i> BY FRAN
                </div>
            </div>

            {{-- Contenido --}}
            <div class="col-md-10 py-4 px-4">

                @if(session('success'))
                <div class="alert alert-custom alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @yield('contenido')
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>