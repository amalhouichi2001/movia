<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center
                bg-gradient-to-br from-blue-100 via-white to-gray-100 px-4">

        <div class="w-full max-w-md">

            <!-- CARD -->
            <div class="bg-white rounded-3xl shadow-2xl p-8 sm:p-10">

                <!-- LOGO -->
                <div class="text-center mb-8">
                    <img src="/images/logo-movia.png"
                         class="h-16 mx-auto mb-4"
                         alt="MOVIA">

                    <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">
                        Créer un compte
                    </h1>

                    <p class="text-gray-500 mt-2 text-sm">
                        Rejoignez MOVIA en quelques secondes
                    </p>
                </div>

                <!-- FORM -->
                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf

                    <!-- NAME -->
                    <div>
                        <x-input-label for="name" value="Nom complet" />
                        <x-text-input
                            id="name"
                            class="block mt-2 w-full rounded-xl
                                   focus:ring-2 focus:ring-blue-500 transition"
                            type="text"
                            name="name"
                            :value="old('name')"
                            required
                            autofocus
                        />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- EMAIL -->
                    <div>
                        <x-input-label for="email" value="Adresse email" />
                        <x-text-input
                            id="email"
                            class="block mt-2 w-full rounded-xl
                                   focus:ring-2 focus:ring-blue-500 transition"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                        />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- PASSWORD -->
                    <div>
                        <x-input-label for="password" value="Mot de passe" />
                        <x-text-input
                            id="password"
                            class="block mt-2 w-full rounded-xl
                                   focus:ring-2 focus:ring-blue-500 transition"
                            type="password"
                            name="password"
                            required
                        />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- CONFIRM PASSWORD -->
                    <div>
                        <x-input-label for="password_confirmation" value="Confirmer le mot de passe" />
                        <x-text-input
                            id="password_confirmation"
                            class="block mt-2 w-full rounded-xl
                                   focus:ring-2 focus:ring-blue-500 transition"
                            type="password"
                            name="password_confirmation"
                            required
                        />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                            class="w-full bg-blue-600 text-white py-3.5
                                   rounded-xl font-semibold text-lg
                                   hover:bg-blue-700 hover:shadow-lg
                                   transition-all duration-300">
                        Créer mon compte
                    </button>
                </form>

                <!-- DIVIDER -->
                <div class="my-8 flex items-center gap-3 text-gray-400 text-xs">
                    <div class="flex-1 h-px bg-gray-200"></div>
                    <span>Déjà inscrit ?</span>
                    <div class="flex-1 h-px bg-gray-200"></div>
                </div>

                <!-- LOGIN LINK -->
                <div class="text-center text-sm text-gray-600">
                    <a href="{{ route('login') }}"
                       class="text-blue-600 font-semibold hover:underline">
                        Se connecter à mon compte
                    </a>
                </div>

            </div>

            <!-- FOOTER -->
            <p class="text-center mt-6 text-xs text-gray-500">
                © {{ date('Y') }} MOVIA — Déménagement rapide & fiable
            </p>

        </div>
    </div>
</x-guest-layout>
