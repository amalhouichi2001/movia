@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-8 pt-20 pb-12">

    <!-- HEADER -->
    <div class="mb-12 flex flex-col sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                📊 Admin Dashboard
                <span class="text-xs bg-red-100 text-red-600 px-3 py-1 rounded-full">
                    ADMIN
                </span>
            </h1>
            <p class="text-gray-500 mt-1">
                Vue globale et statistiques de la plateforme Movia
            </p>
        </div>

        <!-- ACTIONS -->
        <div class="mt-4 sm:mt-0 flex gap-3">
            <a href="{{ route('admin.users') }}"
               class="px-4 py-2 rounded-lg text-sm bg-blue-600 text-white hover:bg-blue-700 transition">
                👤 Utilisateurs
            </a>

            <a href="{{ route('admin.quotes') }}"
               class="px-4 py-2 rounded-lg text-sm bg-gray-200 text-gray-700 hover:bg-gray-300 transition">
                📦 Devis
            </a>
        </div>

    </div>

    <!-- STATS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        <!-- USERS -->
        <div class="bg-white rounded-xl shadow p-6 flex items-center gap-4
                    hover:shadow-lg transition">
            <div class="p-4 bg-blue-100 text-blue-600 rounded-xl text-2xl">
                👤
            </div>
            <div>
                <p class="text-sm text-gray-500">Utilisateurs</p>
                <p class="text-3xl font-bold text-gray-800">{{ $users }}</p>
            </div>
        </div>

        <!-- ADMINS -->
        <div class="bg-white rounded-xl shadow p-6 flex items-center gap-4
                    hover:shadow-lg transition">
            <div class="p-4 bg-red-100 text-red-600 rounded-xl text-2xl">
                🛡
            </div>
            <div>
                <p class="text-sm text-gray-500">Administrateurs</p>
                <p class="text-3xl font-bold text-gray-800">{{ $admins }}</p>
            </div>
        </div>

        <!-- TRANSPORTERS -->
        <div class="bg-white rounded-xl shadow p-6 flex items-center gap-4
                    hover:shadow-lg transition">
            <div class="p-4 bg-green-100 text-green-600 rounded-xl text-2xl">
                🚚
            </div>
            <div>
                <p class="text-sm text-gray-500">Transporteurs</p>
                <p class="text-3xl font-bold text-gray-800">{{ $transporters }}</p>
            </div>
        </div>

    </div>

    <!-- CHART -->
    <div class="bg-white rounded-xl shadow mt-12 p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-semibold text-gray-700">
                Répartition des rôles
            </h2>
            <span class="text-sm text-gray-400">
                Total utilisateurs
            </span>
        </div>

        <canvas id="rolesChart" height="110"></canvas>
    </div>

</div>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('rolesChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Utilisateurs', 'Admins', 'Transporteurs'],
            datasets: [{
                label: 'Total',
                data: [
                    {{ $users }},
                    {{ $admins }},
                    {{ $transporters }}
                ],
                backgroundColor: ['#3B82F6', '#EF4444', '#10B981'],
                borderRadius: 10,
                barThickness: 50
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#111827',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    padding: 10
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: { color: '#E5E7EB' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
</script>

@endsection
