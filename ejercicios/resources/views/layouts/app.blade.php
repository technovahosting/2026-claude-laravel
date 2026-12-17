{{-- Lección 3. Plantilla base: las demás vistas la extienden y llenan la sección "content". --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Tareas')</title>
</head>
<body>
    <nav>
        <a href="{{ route('tasks.index') }}">Tareas</a>
        <a href="{{ route('tasks.create') }}">Nueva</a>
    </nav>

    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif

    <main>
        @yield('content')
    </main>
</body>
</html>
