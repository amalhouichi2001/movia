@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-16">

    <h1 class="text-3xl font-bold mb-8">
        📦 Devis reçus
    </h1>

    <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Client</th>
                    <th class="px-4 py-3">Trajet</th>
                    <th class="px-4 py-3">Logement</th>
                    <th class="px-4 py-3">Détails</th>
                    <th class="px-4 py-3">Badges</th>
                    <th class="px-4 py-3">Date</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @foreach($quotes as $quote)
                <tr class="hover:bg-gray-50">

                    <!-- CLIENT -->
                    <td class="px-4 py-3">
                        <div class="font-semibold">{{ $quote->name }}</div>
                        <div class="text-gray-500">{{ $quote->phone }}</div>
                    </td>

                    <!-- TRAJET -->
                    <td class="px-4 py-3">
                        {{ $quote->from_city }} → {{ $quote->to_city }}
                    </td>

                    <!-- LOGEMENT -->
                    <td class="px-4 py-3">
                        {{ $quote->housing_type }}<br>
                        Étage : {{ $quote->floor ?? 'RDC' }}<br>
                        Ascenseur :
                        {{ $quote->has_elevator ? 'Oui' : 'Non' }}
                    </td>

                    <!-- DESCRIPTION -->
                    <td class="px-4 py-3 text-sm">
                        <div><strong>FR :</strong> {{ $quote->description_fr ?? '—' }}</div>
                        <div dir="rtl" class="text-right mt-1">
                            <strong>AR :</strong> {{ $quote->description_ar ?? '—' }}
                        </div>
                    </td>

                    <!-- BADGES -->
                    <td class="px-4 py-3 space-x-1">
                        <span class="inline-block bg-orange-100 text-orange-700 px-2 py-1 rounded text-xs">
                            ⚡ Rapide
                        </span>
                        <span class="inline-block bg-green-100 text-green-700 px-2 py-1 rounded text-xs">
                            🛡️ Fiable
                        </span>
                    </td>

                    <!-- DATE -->
                    <td class="px-4 py-3 text-gray-500">
                        {{ $quote->created_at->format('d/m/Y') }}
                    </td>
                    <td class="p-3 text-center">
    @if($quote->status === 'pending')
        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">
            ⏳ En attente d’appel
        </span>
    @elseif($quote->status === 'accepted')
        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">
            ✅ Accepté
        </span>
    @else
        <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">
            ❌ Refusé
        </span>
    @endif
</td>

<td class="p-3 text-center">
    @if($quote->status === 'pending')
        <form method="POST"
              action="{{ route('admin.quotes.status', $quote) }}"
              class="flex gap-2 justify-center">
            @csrf
            @method('PATCH')

            <button name="status" value="accepted"
                    class="bg-green-600 text-white px-3 py-1 rounded text-xs">
                Accepter
            </button>

            <button name="status" value="refused"
                    class="bg-red-600 text-white px-3 py-1 rounded text-xs">
                Refuser
            </button>
        </form>
    @else
        —
    @endif
</td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection
