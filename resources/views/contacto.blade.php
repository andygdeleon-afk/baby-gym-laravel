<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baby Gym | Contacto</title>
    <!-- Incluimos Tailwind CSS CDN para un diseño rápido y limpio -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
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
                <a href="/" class="text-white font-medium hover:text-yellow-200 transition duration-150">Inicio</a>
                <a href="/acerca" class="text-white font-medium hover:text-yellow-200 transition duration-150">Acerca de</a>
                <a href="/contacto" class="text-white font-medium hover:text-yellow-200 transition duration-150">Contacto</a>
            </div>
        </nav>
    </header>

    <!-- Contenido Principal: Contacto -->
    <main class="flex-grow flex items-start justify-center p-8">
        <div class="w-full max-w-2xl bg-white p-8 rounded-xl shadow-2xl border-t-4 border-pink-500">
            <h1 class="text-4xl font-extrabold text-pink-600 mb-6 text-center">
                Contáctanos
            </h1>
            <p class="text-lg text-gray-600 mb-8 text-center">
                Estamos listos para resolver tus dudas y ayudarte a inscribir a tu bebé.
            </p>

            <div class="space-y-6">
                <!-- Información de Contacto Ficticia -->
                <div class="flex items-center space-x-4 p-4 bg-yellow-50 rounded-lg">
                    <svg class="w-6 h-6 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <div>
                        <p class="font-semibold text-gray-700">Correo Electrónico:</p>
                        <p class="text-pink-600">info@babygym.com</p>
                    </div>
                </div>

                <div class="flex items-center space-x-4 p-4 bg-yellow-50 rounded-lg">
                    <svg class="w-6 h-6 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.128a11.042 11.042 0 005.516 5.516l1.128-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    <div>
                        <p class="font-semibold text-gray-700">Teléfono:</p>
                        <p class="text-pink-600">(502) 1234-5678</p>
                    </div>
                </div>

                <div class="flex items-center space-x-4 p-4 bg-yellow-50 rounded-lg">
                    <svg class="w-6 h-6 text-pink-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <div>
                        <p class="font-semibold text-gray-700">Dirección:</p>
                        <p class="text-pink-600">Av. Juguetes Felices #456, Ciudad Bebé</p>
                    </div>
                </div>

                <div class="pt-4 border-t mt-6">
                    <p class="text-center text-sm text-gray-500">
                        ¡Visítanos en persona para ver nuestras instalaciones seguras y adaptadas!
                    </p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer Común -->
    <footer class="bg-gray-800 text-white p-4 text-center text-sm">
        &copy; 2024 Baby Gym. Todos los derechos reservados. | Proyecto Laravel Básico.
    </footer>

</body>
</html>