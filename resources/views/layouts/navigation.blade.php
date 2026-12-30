<nav x-data="{ open: false }"
     class="bg-white border-b border-gray-100 fixed w-full z-50">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- LEFT -->
            <div class="flex items-center gap-8">

                <!-- LOGO -->
                <a href="{{ auth()->check()
                        ? (auth()->user()->role === 'admin'
                            ? route('admin.dashboard')
                            : route('dashboard'))
                        : url('/') }}"
                   class="flex items-center gap-2">

                    <img src="/images/logo-movia.png" class="h-9" alt="MOVIA">
                    <span class="font-bold text-blue-700 text-lg hidden sm:block">
                        MOVIA
                    </span>
                </a>

                <!-- DESKTOP LINKS -->
                @auth
                <div class="hidden sm:flex gap-6">

                    @if(auth()->user()->role !== 'admin')
                        <x-nav-link :href="route('dashboard')"
                                    :active="request()->routeIs('dashboard')">
                            Dashboard
                        </x-nav-link>
                    @endif

                    <x-nav-link :href="route('quote.create')"
                                :active="request()->routeIs('quote.*')">
                        Devis
                    </x-nav-link>

                    @if(auth()->user()->role === 'admin')
                        <x-nav-link :href="route('admin.dashboard')"
                                    :active="request()->routeIs('admin.*')">
                            Admin
                        </x-nav-link>
                    @endif

                </div>
                @endauth
            </div>

            <!-- RIGHT -->
            <div class="flex items-center gap-4">

                @auth
                <!-- USER DROPDOWN -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="flex items-center gap-2 px-3 py-2 rounded-lg
                                   text-sm font-medium text-gray-600
                                   hover:bg-gray-100 transition">

                            <span>{{ Auth::user()->name }}</span>

                            <svg class="h-4 w-4 text-gray-400" fill="currentColor"
                                 viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0
                                         L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4
                                         a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                      clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                         this.closest('form').submit();">
                                Déconnexion
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
                @else
                <!-- GUEST -->
                <a href="{{ route('login') }}"
                   class="text-sm text-gray-600 hover:text-blue-600">
                    Connexion
                </a>

                <a href="{{ route('register') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg
                          text-sm hover:bg-blue-700 transition">
                    Inscription
                </a>
                @endauth

                <!-- HAMBURGER -->
                <button @click="open = !open"
                        class="sm:hidden inline-flex items-center justify-center
                               p-2 rounded-md text-gray-500
                               hover:bg-gray-100 transition">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'block': !open }"
                              stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'block': open, 'hidden': !open }"
                              stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- MOBILE MENU -->
    <div x-show="open" x-transition
         class="sm:hidden bg-white border-t border-gray-100">

        @auth
        <div class="px-4 py-3 space-y-2">

            @if(auth()->user()->role !== 'admin')
                <x-responsive-nav-link :href="route('dashboard')">
                    Dashboard
                </x-responsive-nav-link>
            @endif

            <x-responsive-nav-link :href="route('quote.create')">
                Devis
            </x-responsive-nav-link>

            @if(auth()->user()->role === 'admin')
                <x-responsive-nav-link :href="route('admin.dashboard')">
                    Admin
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="border-t px-4 py-3">
            <div class="font-medium text-gray-800">
                {{ Auth::user()->name }}
            </div>
            <div class="text-sm text-gray-500">
                {{ Auth::user()->email }}
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <x-responsive-nav-link :href="route('logout')"
                    onclick="event.preventDefault();
                             this.closest('form').submit();">
                    Déconnexion
                </x-responsive-nav-link>
            </form>
        </div>
        @else
        <div class="px-4 py-4 space-y-2">
            <x-responsive-nav-link :href="route('login')">
                Connexion
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('register')">
                Inscription
            </x-responsive-nav-link>
        </div>
        @endauth
    </div>
</nav>
