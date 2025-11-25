<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baby Gym | Acerca de</title>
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

    <!-- Contenido Principal: Acerca de -->
    <main class="flex-grow flex items-start justify-center p-8">
        <div class="w-full max-w-3xl bg-white p-10 rounded-xl shadow-2xl border-t-4 border-pink-500">
            <h1 class="text-4xl font-extrabold text-pink-600 mb-6 text-center">
                Nuestra Misión en Baby Gym
            </h1>
            <p class="text-lg text-gray-600 mb-8 text-center">
                En Baby Gym, creemos que el juego es el trabajo más importante de un niño. Nuestro objetivo es fomentar un desarrollo integral en los primeros años de vida.
            </p>

            <div class="space-y-8">
                <!-- Sección de Filosofía -->
                <section>
                    <h2 class="text-2xl font-semibold text-gray-800 border-b pb-2 mb-4 flex items-center">
                        <span class="text-pink-500 mr-2 text-3xl">✨</span> Filosofía
                    </h2>
                    <p class="text-gray-700">
                        Nos enfocamos en la estimulación temprana a través de actividades lúdicas que desarrollan la motricidad gruesa, la coordinación y la socialización. Cada rincón de nuestro gimnasio está diseñado pensando en la seguridad y el estímulo de los sentidos.
                    </p>
                </section>

                <!-- Sección de Valores -->
                <section>
                    <h2 class="text-2xl font-semibold text-gray-800 border-b pb-2 mb-4 flex items-center">
                        <span class="text-yellow-500 mr-2 text-3xl">💛</span> Nuestros Valores
                    </h2>
                    <ul class="list-disc list-inside text-gray-700 space-y-2 ml-4">
                        <li>**Seguridad:** Entorno completamente acolchado y supervisado.</li>
                        <li>**Exploración:** Materiales y texturas que invitan al descubrimiento.</li>
                        <li>**Afecto:** Un equipo de profesionales dedicado y cariñoso.</li>
                        <li>**Crecimiento:** Actividades adaptadas a cada etapa del desarrollo (0 a 3 años).</li>
                    </ul>
                </section>
            </div>
            
            <div class="mt-10 text-center">
                 <a href="/contacto" class="bg-pink-500 hover:bg-pink-600 text-white font-bold py-3 px-6 rounded-lg transition duration-300 transform hover:scale-105 shadow-lg">
                    ¡Únete a la Aventura!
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