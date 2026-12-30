<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin') · UniShare Admin</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
          crossorigin="anonymous">

    @vite(['resources/css/layout.css', 'resources/js/layout.js'])
    @stack('styles')
</head>
<body>
    <div class="layout-app">
        @include('admin.partials.sidebar')
        <div class="layout-backdrop" data-sidebar-close></div>
        <div class="layout-content">
            <header class="layout-topbar">
                <button type="button" class="layout-menu-toggle" data-sidebar-toggle aria-label="Buka menu">☰</button>
                <span class="sidebar-logo">UniShare <span class="sidebar-badge">Admin</span></span>
            </header>

            <main class="layout-main">
                @foreach (['status' => 'success', 'success' => 'success', 'error' => 'danger'] as $key => $color)
                    @if (session($key))
                        <div class="alert alert-{{ $color }}">{{ session($key) }}</div>
                    @endif
                @endforeach

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>