<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gestor de Biblioteca')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 text-slate-900 min-h-screen">
    <div class="max-w-5xl mx-auto p-6">
        @yield('content')
    </div>
</body>
</html>