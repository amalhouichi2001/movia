@extends('layouts.app')

@section('content')
    <div class="py-10 max-w-7xl mx-auto pt-20 pb-12">

        <h1 class="text-2xl font-bold mb-6">
            👤 Gestion des utilisateurs
        </h1>

        <div class="bg-white shadow rounded-xl overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">Nom</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">Rôle</th>
                        <th class="px-4 py-3 text-left">Créé le</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-4 py-3">{{ $user->name }}</td>
                            <td class="px-4 py-3">{{ $user->email }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded text-xs
                                    {{ $user->role === 'admin'
                                        ? 'bg-red-100 text-red-600'
                                        : 'bg-blue-100 text-blue-600' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                {{ $user->created_at->format('d/m/Y') }}
                            </td>
                        <td class="flex gap-2 p-3">
        <a href="{{ route('admin.users.edit',$user) }}"
           class="px-3 py-1 bg-blue-600 text-white rounded">Edit</a>

        <form method="POST"
              action="{{ route('admin.users.destroy',$user) }}">
            @csrf @method('DELETE')
            <button class="px-3 py-1 bg-red-600 text-white rounded">
                Delete
            </button>
        </form>
    </td>
</tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-6 text-gray-500">
                                Aucun utilisateur trouvé
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->links() }}
        </div>

    </div>
@endsection
