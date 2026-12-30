<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MOVIA') }} – Déménagement rapide & fiable</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind / Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-gray-100">

    <!-- BACK TO HOME -->
    <div class="absolute top-6 left-6">
        <a href="/" class="flex items-center gap-2 text-blue-600 font-semibold hover:underline">
            ← Accueil
        </a>
    </div>

    <!-- CENTER -->
    <div class="min-h-screen flex items-center justify-center px-4">

        <div class="w-full max-w-md">

            <!-- LOGO -->
            <div class="text-center mb-6">
                
                <h1 class="text-2xl font-bold text-gray-800">
                    MOVIA
                </h1>

                <p class="text-sm text-gray-500">
                    Déménagement rapide & fiable
                </p>
            </div>

            <!-- CARD -->
            <div class="bg-white shadow-xl rounded-2xl px-8 py-6">
                {{ $slot }}
            </div>

            <!-- FOOTER -->
            <div class="text-center mt-6 text-xs text-gray-500">
                © {{ date('Y') }} MOVIA — Tous droits réservés
            </div>

        </div>
    </div>

</body>
</html>
