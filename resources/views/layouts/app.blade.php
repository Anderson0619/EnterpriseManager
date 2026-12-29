
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Enterprise Manager')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <div class="app-container">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="sidebar-brand">
                <div class="brand-icon">EM</div>
                <span>Enterprise Manager</span>
            </div>

            <nav class="sidebar-nav">

                <p class="nav-section-title">GENERAL</p>

                <a href="{{ url('/') }}"
                   class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                    <span>▦</span>
                    Dashboard
                </a>

                <p class="nav-section-title">GESTIÓN EMPRESARIAL</p>

                <a href="{{ route('employees.index') }}"
                   class="nav-link {{ request()->is('employees*') ? 'active' : '' }}">
                    <span>♙</span>
                    Empleados
                </a>

                <a href="{{ route('departments.index') }}" class="nav-link {{ request()->is('departments*') ? 'active' : '' }}">
                    <span>▤</span>
                    Departamentos
                </a>

                <p class="nav-section-title">ADMINISTRACIÓN</p>

                <a href="#" class="nav-link">
                    <span>▥</span>
                    Reportes
                </a>

                <a href="#" class="nav-link">
                    <span>⚙</span>
                    Configuración
                </a>

            </nav>

            <div class="sidebar-footer">
                Sistema de gestión empresarial
                <small>Versión 1.0.0</small>
            </div>

        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <div class="main-wrapper">

            <header class="topbar">
                <div>
                    <h2>@yield('header', 'Panel de administración')</h2>
                </div>

                <div class="topbar-user">
                    <div class="user-avatar">A</div>
                    <div>
                        <strong>Administrador</strong>
                        <small>Usuario del sistema</small>
                    </div>
                </div>
            </header>

            <main class="app-main">
                @yield('content')
            </main>

        </div>

    </div>

</body>
</html>
