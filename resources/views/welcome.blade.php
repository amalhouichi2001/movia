<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <title>MOVIA | Déménagement rapide & fiable</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="bg-white text-gray-800">

<!-- ================= HEADER ================= -->
<header class="fixed top-0 w-full bg-white shadow z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <!-- Logo -->
        <div class="flex items-center gap-5">
            <img src="/images/logo-movia.png" class="h-14" alt="MOVIA">
            
        </div>

        <!-- Desktop Menu -->
        <nav class="hidden md:flex gap-8 font-medium">
            <a href="#services" class="hover:text-blue-600">Services</a>
            <a href="#why" class="hover:text-blue-600">Pourquoi</a>
            <a href="#contact" class="hover:text-blue-600">Contact</a>
        </nav>

        <!-- Language + Burger -->
        <div class="flex items-center gap-4">
            <!-- Lang icon -->
            <div class="relative">
                <button id="lang-btn" class="text-xl">🌐</button>
                <div id="lang-menu"
                     class="hidden absolute right-0 mt-3 bg-white border rounded shadow w-32 text-sm">
                    <a href="/lang/fr" class="block px-4 py-2 hover:bg-gray-100">Français</a>
                    <a href="/lang/en" class="block px-4 py-2 hover:bg-gray-100">English</a>
                    <a href="/lang/ar" class="block px-4 py-2 hover:bg-gray-100">العربية</a>
                </div>
            </div>

            <!-- Mobile menu button -->
            <button id="menu-btn" class="md:hidden text-2xl">☰</button>
        </div>
    </div>
</header>

<!-- Mobile Menu -->
<div id="mobile-menu"
     class="hidden fixed inset-0 bg-white z-40 flex flex-col
            items-center justify-center space-y-8 text-xl font-semibold">
    <a href="#services" onclick="closeMenu()">Services</a>
    <a href="#why" onclick="closeMenu()">Pourquoi</a>
    <a href="#contact" onclick="closeMenu()">Contact</a>
</div>

<!-- ================= HERO ================= -->
<section class="pt-32 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

        <!-- Text -->
        <div class="text-center md:text-left">
            <h1 data-aos="fade-up"
                class="text-4xl md:text-5xl font-bold leading-tight">
                MOVIA <br>
                <span class="text-blue-600">
                    Déménagement rapide & fiable
                </span>
            </h1>

            <p data-aos="fade-up" data-aos-delay="200"
               class="mt-6 text-lg text-gray-600">
                Une plateforme moderne qui connecte clients et professionnels du déménagement partout en Tunisie.
            </p>

            <div data-aos="fade-up" data-aos-delay="400"
                 class="mt-8">
               <a href="{{ route('quote.create') }}"
                    class="inline-block bg-blue-600 text-white px-7 py-3 rounded-lg
                            hover:bg-blue-700 transition-all duration-300">
                        Demander un devis
                    </a>

            </div>
        </div>

        <!-- Image -->
        <div data-aos="zoom-in">
            <img src="/images/hero-movia.png"
                 class="rounded-xl shadow-xl hover:scale-[1.02]
                        transition-transform duration-500"
                 alt="MOVIA déménagement">
        </div>
    </div>
</section>

<!-- ================= SERVICES ================= -->
<section id="services" class="py-20">
    <div class="max-w-7xl mx-auto px-6 text-center">

        <h2 data-aos="fade-up" class="text-3xl font-bold mb-12">
            Nos Services
        </h2>

        <div class="grid md:grid-cols-3 gap-10">

            <div data-aos="fade-up" data-aos-delay="100"
                 class="p-8 border rounded-xl hover:shadow-xl transition">
                <img src="/icons/truck.svg" class="h-12 mx-auto mb-4">
                <h3 class="font-semibold text-xl">Déménagement</h3>
                <p class="mt-3 text-gray-600">
                    Transport sécurisé et rapide.
                </p>
            </div>

            <div data-aos="fade-up" data-aos-delay="250"
                 class="p-8 border rounded-xl hover:shadow-xl transition">
                <img src="/icons/box.svg" class="h-12 mx-auto mb-4">
                <h3 class="font-semibold text-xl">Emballage</h3>
                <p class="mt-3 text-gray-600">
                    Protection professionnelle.
                </p>
            </div>

            <div data-aos="fade-up" data-aos-delay="400"
                 class="p-8 border rounded-xl hover:shadow-xl transition">
                <img src="/icons/network.svg" class="h-12 mx-auto mb-4">
                <h3 class="font-semibold text-xl">Plateforme</h3>
                <p class="mt-3 text-gray-600">
                    Réseau de transporteurs vérifiés.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- ================= WHY MOVIA ================= -->
<section id="why" class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

        <img src="/images/team-working.png"
             data-aos="fade-right"
             class="rounded-xl shadow-lg"
             alt="Équipe MOVIA">

        <div data-aos="fade-left">
            <h2 class="text-3xl font-bold mb-6">
                Pourquoi choisir MOVIA ?
            </h2>

            <ul class="space-y-4 text-lg">
                <li>✔ Rapidité garantie</li>
                <li>✔ Équipes professionnelles</li>
                <li>✔ Transport sécurisé</li>
                <li>✔ Service moderne & digital</li>
            </ul>
        </div>
    </div>
</section>

<!-- ================= CTA ================= -->
<section class="py-20 bg-blue-600 text-white text-center">
    <h2 data-aos="fade-up" class="text-3xl font-bold mb-6">
        Prêt à déménager en toute confiance ?
    </h2>

    <a href="{{ route('quote.create') }}"
   class="bg-white text-blue-600 px-8 py-3 rounded font-semibold
          hover:bg-gray-100 transition">
 Contactez-nous</a>

</section>

<!-- ================= FOOTER ================= -->
<footer id="contact" class="bg-gray-900 text-gray-300 py-12">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-8">

        <div>
            <h3 class="font-bold text-white text-lg mb-4">MOVIA</h3>
            <p>Déménagement rapide, fiable et moderne.</p>
        </div>

        <div>
            <h3 class="font-bold text-white text-lg mb-4">Contact</h3>
            <p>Email : contact@movia.tn</p>
            <p>Tél : +216 93 085 309</p>
        </div>

        <div>
            <h3 class="font-bold text-white text-lg mb-4">Réseaux</h3>
            <p>Facebook • LinkedIn • Instagram</p>
        </div>
    </div>

    <div class="text-center mt-10 text-sm text-gray-500">
        © {{ date('Y') }} MOVIA. Tous droits réservés.
    </div>
</footer>

<!-- ================= JS ================= -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({
    duration: 900,
    easing: 'ease-out-cubic',
    once: true,
    offset: 80,
});

// Lang menu
document.getElementById('lang-btn').onclick = () =>
    document.getElementById('lang-menu').classList.toggle('hidden');

// Mobile menu
const btn = document.getElementById('menu-btn');
const menu = document.getElementById('mobile-menu');
btn.onclick = () => menu.classList.toggle('hidden');
function closeMenu(){ menu.classList.add('hidden'); }
</script>

</body>
</html>
