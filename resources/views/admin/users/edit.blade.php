@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-6 pt-20 pb-12">

    <!-- TITLE -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">
            ✏️ Modifier l’utilisateur
        </h1>
        <p class="text-gray-500 text-sm mt-1">
            Mettre à jour les informations et le rôle
        </p>
    </div>

    <!-- CARD -->
    <div class="bg-white rounded-xl shadow p-6">

        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')

            <!-- NAME -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Nom
                </label>
                <input
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
            </div>

            <!-- EMAIL -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Email
                </label>
                <input
                    name="email"
                    type="email"
                    value="{{ old('email', $user->email) }}"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
            </div>

            <!-- ROLE -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-600 mb-1">
                    Rôle
                </label>
                <select
                    name="role"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
                    <option value="user" @selected($user->role === 'user')>
                        👤 User
                    </option>
                    <option value="transporter" @selected($user->role === 'transporter')>
                        🚚 Transporter
                    </option>
                    <option value="admin" @selected($user->role === 'admin')>
                        🛡 Admin
                    </option>
                </select>
            </div>

            <!-- ACTIONS -->
            <div class="flex justify-end gap-3">
                <a
                    href="{{ route('admin.users') }}"
                    class="px-4 py-2 rounded-lg text-sm bg-gray-100 text-gray-700 hover:bg-gray-200"
                >
                    Annuler
                </a>

                <button
                    type="submit"
                    class="px-5 py-2 rounded-lg text-sm font-medium bg-indigo-600 text-white hover:bg-indigo-700"
                >
                    💾 Sauvegarder
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
