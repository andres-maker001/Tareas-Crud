<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud de Tareas</title>
    <!-- Script del CDN de Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col justify-between text-gray-800">

    <header class="bg-amber-400 shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold">Control de Tareas en PHP</h1>
            <nav>
                <ul class="flex space-x-6 font-semibold">
                    <li><a href="index.php" class="hover:text-black transition-colors">Inicio</a></li>
                    <li><a href="#" class="hover:text-black transition-colors">Nueva Tarea</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="flex max-w-7xl w-full mx-auto p-6">