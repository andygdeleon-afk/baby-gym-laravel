<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baby Gym | Inicio</title>
    <!-- Incluimos Tailwind CSS CDN para un diseño rápido y limpio -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Usamos la fuente Inter por defecto y un fondo suave */
        body { font-family: 'Inter', sans-serif; background-color: #f7fafc; }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <!-- Navegación Común -->
    <header class="bg-pink-400 shadow-md">
        <nav class="max-w-4xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-white tracking-widest">
                <span class="text-yellow-200">Baby</span> Gym
            </a>
            <div class="space-x-4">
                <!-- Enlaces de navegación usando las rutas definidas en web.php -->
                <a href="/" class="text-white font-medium hover:text-yellow-200 transition duration-150">Inicio</a>
                <a href="/acerca" class="text-white font-medium hover:text-yellow-200 transition duration-150">Acerca de</a>
                <a href="/contacto" class="text-white font-medium hover:text-yellow-200 transition duration-150">Contacto</a>
            </div>
        </nav>
    </header>

    <!-- Contenido Principal: Inicio -->
    <main class="flex-grow flex items-center justify-center p-8">
        <div class="max-w-4xl text-center bg-white p-10 rounded-xl shadow-2xl border-t-4 border-pink-500">
            <h1 class="text-5xl font-extrabold text-pink-600 mb-4">
                ¡Bienvenido a Baby Gym!
            </h1>
            <p class="text-xl text-gray-600 mb-8">
                El lugar ideal para el desarrollo motor y sensorial de tu bebé. Creamos un ambiente seguro y divertido para los pequeños exploradores de 0 a 3 años.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="/acerca" class="bg-pink-500 hover:bg-pink-600 text-white font-bold py-3 px-6 rounded-lg transition duration-300 transform hover:scale-105 shadow-lg">
                    Conoce Nuestra Misión
                </a>
                <a href="/contacto" class="bg-yellow-400 hover:bg-yellow-500 text-gray-800 font-bold py-3 px-6 rounded-lg transition duration-300 transform hover:scale-105 shadow-lg">
                    Agenda una Clase de Prueba
                </a>
            </div>
        </div>
    </main>

    <!-- Footer Común -->
    <footer class="bg-gray-800 text-white p-4 text-center text-sm">
        &copy; 2024 Baby Gym. Todos los derechos reservados. | Proyecto Laravel Básico.
    </footer>

</body>
</html>