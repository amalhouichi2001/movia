@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-16 px-6">

    <h1 class="text-3xl font-bold mb-8 text-center">
        Demande de devis | طلب عرض سعر
    </h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 mb-6 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('quote.store') }}" class="space-y-6">
        @csrf

        <!-- Infos client -->
        <div class="grid md:grid-cols-2 gap-4">
            <input class="w-full border p-3 rounded" name="name" placeholder="Nom complet | الاسم الكامل">
            <input class="w-full border p-3 rounded" name="phone" placeholder="Téléphone | الهاتف">
        </div>

        <input class="w-full border p-3 rounded" name="email" placeholder="Email (optionnel)">

        <!-- Villes -->
        <div class="grid md:grid-cols-2 gap-4">
            <input class="border p-3 rounded" name="from_city" placeholder="Ville départ | مدينة الانطلاق">
            <input class="border p-3 rounded" name="to_city" placeholder="Ville arrivée | مدينة الوصول">
        </div>

        <!-- Date + logement -->
        <div class="grid md:grid-cols-2 gap-4">
            <input type="date" class="border p-3 rounded" name="move_date">

            <select class="border p-3 rounded" name="housing_type">
                <option value="">Type de logement | نوع السكن</option>
                <option>Appartement | شقة</option>
                <option>Maison | منزل</option>
                <option>Bureau | مكتب</option>
            </select>
        </div>

        <!-- Étage + Ascenseur -->
        <div class="grid md:grid-cols-2 gap-4">
            <input type="number"
                   min="0"
                   class="border p-3 rounded"
                   name="floor"
                   placeholder="Étage (ex: 3) | الطابق">

            <select class="border p-3 rounded" name="has_elevator">
                <option value="1">Ascenseur : Oui | نعم</option>
                <option value="0">Ascenseur : Non | لا</option>
            </select>
        </div>

        <!-- Description FR + AR -->
        <div class="grid md:grid-cols-2 gap-4">
            <textarea class="border p-3 rounded"
                      name="description_fr"
                      rows="4"
                      placeholder="Détails (Français)"></textarea>

            <textarea class="border p-3 rounded text-right"
                      dir="rtl"
                      name="description_ar"
                      rows="4"
                      placeholder="تفاصيل إضافية (العربية)"></textarea>
        </div>

        <button class="w-full bg-blue-600 text-white py-3 rounded hover:bg-blue-700">
            Envoyer la demande | إرسال الطلب
        </button>
    </form>
</div>
@endsection
