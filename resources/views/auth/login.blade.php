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
                        Connexion
                    </h1>

                    <p class="text-gray-500 mt-2 text-sm">
                        Accédez à votre espace MOVIA
                    </p>
                </div>

                <!-- INFO MESSAGE -->
                @if (url()->previous() && str_contains(url()->previous(), '/devis'))
                    <div class="mb-6 bg-blue-50 border border-blue-100
                                text-blue-700 p-4 rounded-xl text-sm text-center">
                        🔒 Veuillez vous connecter pour demander un devis
                    </div>
                @endif

                <!-- SESSION STATUS -->
                <x-auth-session-status class="mb-6" :status="session('status')" />

                <!-- FORM -->
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- EMAIL -->
                    <div>
                        <x-input-label for="email" value="Adresse email" />
                        <x-text-input
                            id="email"
                            class="block mt-2 w-full rounded-xl
                                   focus:ring-2 focus:ring-blue-500
                                   transition"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autofocus
                        />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- PASSWORD -->
                    <div>
                        <x-input-label for="password" value="Mot de passe" />
                        <x-text-input
                            id="password"
                            class="block mt-2 w-full rounded-xl
                                   focus:ring-2 focus:ring-blue-500
                                   transition"
                            type="password"
                            name="password"
                            required
                        />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- OPTIONS -->
                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center gap-2 text-gray-600">
                            <input type="checkbox" name="remember"
                                   class="rounded border-gray-300
                                          text-blue-600 focus:ring-blue-500">
                            Se souvenir de moi
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-blue-600 font-medium hover:underline">
                                Mot de passe oublié ?
                            </a>
                        @endif
                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                            class="w-full bg-blue-600 text-white py-3.5
                                   rounded-xl font-semibold text-lg
                                   hover:bg-blue-700 hover:shadow-lg
                                   transition-all duration-300">
                        Se connecter
                    </button>
                </form>

                <!-- DIVIDER -->
                <div class="my-8 flex items-center gap-3 text-gray-400 text-xs">
                    <div class="flex-1 h-px bg-gray-200"></div>
                    <span>Nouveau sur MOVIA ?</span>
                    <div class="flex-1 h-px bg-gray-200"></div>
                </div>

                <!-- REGISTER -->
                <div class="text-center text-sm text-gray-600">
                    <a href="{{ route('register') }}"
                       class="text-blue-600 font-semibold hover:underline">
                        Créer un compte gratuitement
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
