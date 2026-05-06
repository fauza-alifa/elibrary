<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpusnas</title>


    {{-- goggle font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=DM+Sans:ital,wght@0,400;0,500;0,600;1,400&display=swap"
        rel="stylesheet">


    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/css/landing.css', 'resources/js/app.js'])
</head>

<body class="font-sansmono">
    <!-- Navbar -->
    <header
        class="fixed top-0 left-0 w-full z-50 px-4 py-6 flex items-center justify-between bg-linear-to-b from-white via-white/90 to-white/0 lg:flex lg:py-0">
        <img src="{{ asset('assets/Logo Nextory.png') }}" alt="logo" class="w-18" />
        <div class="flex items-center gap-3">
            <button id="menuBtn"
                class="lg:hidden bg-black w-10 h-10 flex items-center justify-center rounded-full transition-all duration-300 ease-in-out hover:cursor-pointer hover:bg-turqoise hover:scale-105">
                <i id="menuIcon" class="ri-menu-line text-white text-xl"></i>
            </button>

            <!-- Mobile Menu -->
            <div id="mobileMenu"
                class="fixed top-0 left-0 w-full bg-white z-40 hidden lg:hidden transition-all duration-300">
                <div class="px-4 py-6">
                    <button id="closeBtn"
                        class="top-0 ms-auto bg-black w-10 h-10 flex items-center justify-center rounded-full transition-all duration-300 ease-in-out hover:cursor-pointer hover:bg-turqoise hover:scale-105">
                        <i class="ri-close-line text-white text-xl"></i>
                    </button>
                </div>
                <div class="flex flex-col px-4 py-6 gap-4 border-t border-gray-100">
                    <a href="{{ route('welcome') }}"
                        class="text-gray-700 hover:text-turqoise transition-all duration-300 font-medium py-2">Home</a>
                    <a href="#books"
                        class="text-gray-700 hover:text-turqoise transition-all duration-300 font-medium py-2">Books</a>
                    <a href="#categories"
                        class="text-gray-700 hover:text-turqoise transition-all duration-300 font-medium py-2">Categories</a>
                    <a href="#how"
                        class="text-gray-700 hover:text-turqoise transition-all duration-300 font-medium py-2">How
                        to Borrow</a>
                    <a href="#about"
                        class="text-gray-700 hover:text-turqoise transition-all duration-300 font-medium py-2">About
                        Us</a>
                    <a href="{{ route('login') }}">
                        <div class="flex flex-col gap-3 pt-4 border-t border-gray-100">
                            <button
                                class="bg-black text-white px-5 py-2 rounded-xl transition-all duration-300 ease-in-out hover:cursor-pointer hover:bg-turqoise hover:scale-105 w-full">
                                Login
                            </button>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden lg:flex items-center gap-8 px-4 py-6">
                <nav class="flex items-center gap-6">
                    <a href="{{ route('welcome') }}"
                        class="text-gray-700 hover:text-turqoise transition-all duration-300 font-medium">Home</a>
                    <a href="#books"
                        class="text-gray-700 hover:text-turqoise transition-all duration-300 font-medium">Books</a>
                    <a href="#categories"
                        class="text-gray-700 hover:text-turqoise transition-all duration-300 font-medium">Categories</a>
                    <a href="#how"
                        class="text-gray-700 hover:text-turqoise transition-all duration-300 font-medium">How to
                        Borrow</a>
                    <a href="#about"
                        class="text-gray-700 hover:text-turqoise transition-all duration-300 font-medium">About
                        Us</a>
                </nav>
                <a href="{{ route('login') }}">
                    <div class="flex items-center gap-3">
                        <button
                            class="bg-black text-white px-5 py-2 rounded-xl transition-all duration-300 ease-in-out hover:cursor-pointer hover:bg-turqoise hover:scale-105">
                            Login
                        </button>
                    </div>
                </a>
            </div>
        </div>
    </header>

    @yield('content')

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-20">
        <div class="max-w-7xl mx-auto px-4 py-10">
            <!-- Top Section -->
            <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start gap-8">
                <!-- Logo Section -->
                <div class="text-center lg:text-left">
                    <div class="flex items-center justify-center lg:justify-start gap-2 mb-3">
                        <img src="{{ asset('assets/Logo Nextory.png') }}" alt="Logo"
                            class="w-10 h-10 object-contain" />
                        <span class="font-artifika text-xl text-peach">Nextory</span>
                    </div>
                    <p class="text-gray-400 text-sm flex items-center justify-center lg:justify-start gap-2">
                        <span>E-library</span>
                    </p>
                    <div class="flex justify-center lg:justify-start gap-3 mt-4">
                        <a href="#"
                            class="w-8 h-8 bg-gray-800 rounded-full flex items-center justify-center hover:bg-peach hover:text-gray-900 transition-all duration-300">
                            <i class="ri-instagram-line text-sm"></i>
                        </a>
                        <a href="#"
                            class="w-8 h-8 bg-gray-800 rounded-full flex items-center justify-center hover:bg-peach hover:text-gray-900 transition-all duration-300">
                            <i class="ri-whatsapp-line text-sm"></i>
                        </a>
                        <a href="#"
                            class="w-8 h-8 bg-gray-800 rounded-full flex items-center justify-center hover:bg-peach hover:text-gray-900 transition-all duration-300">
                            <i class="ri-youtube-fill text-sm"></i>
                        </a>
                    </div>
                </div>

                <!-- Links Section -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-8 flex-1 max-w-2xl">
                    <!-- Navigation -->
                    <div>
                        <h4 class="font-artifika text-peach text-sm mb-3 flex items-center gap-2">
                            <i class="ri-compass-line"></i>
                            <span>NAVIGATION</span>
                        </h4>
                        <ul class="space-y-2">
                            <li>
                                <a href="#books"
                                    class="text-gray-400 hover:text-peach text-sm transition-colors flex items-center gap-2">
                                    Books
                                </a>
                            </li>
                            <li>
                                <a href="#categories"
                                    class="text-gray-400 hover:text-peach text-sm transition-colors flex items-center gap-2">
                                    Categories
                                </a>
                            </li>
                            <li>
                                <a href="#how"
                                    class="text-gray-400 hover:text-peach text-sm transition-colors flex items-center gap-2">
                                    How to Borrow
                                </a>
                            </li>
                            <li>
                                <a href="#about"
                                    class="text-gray-400 hover:text-peach text-sm transition-colors flex items-center gap-2">
                                    About Us
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Categories -->
                    <div>
                        <h4 class="font-artifika text-peach text-sm mb-3 flex items-center gap-2">
                            <i class="ri-book-shelf-line"></i>
                            <span>CATEGORIES</span>
                        </h4>
                        <ul class="space-y-2">
                            <li>
                                <div
                                    class="text-gray-400 hover:text-peach text-sm transition-colors flex items-center gap-2">
                                    Fiction
                                </div>
                            </li>
                            <li>
                                <div
                                    class="text-gray-400 hover:text-peach text-sm transition-colors flex items-center gap-2">
                                    Non-Fiction
                                </div>
                            </li>
                            <li>
                                <div
                                    class="text-gray-400 hover:text-peach text-sm transition-colors flex items-center gap-2">
                                    Education
                                </div>
                            </li>
                            <li>
                                <div
                                    class="text-gray-400 hover:text-peach text-sm transition-colors flex items-center gap-2">
                                    Religion
                                </div>
                            </li>
                            <li>
                                <div
                                    class="text-gray-400 hover:text-peach text-sm transition-colors flex items-center gap-2">
                                    More...
                                </div>
                            </li>
                        </ul>
                    </div>

                    <!-- Contact -->
                    <div>
                        <h4 class="font-artifika text-peach text-sm mb-3 flex items-center gap-2">
                            <i class="ri-headphone-line"></i>
                            <span>CONTACT</span>
                        </h4>
                        <ul class="space-y-3">
                            <li class="flex items-center gap-3 text-gray-400 text-sm">
                                <span>+62 812 3456 7890</span>
                            </li>
                            <li class="flex items-center gap-3 text-gray-400 text-sm">
                                <span>hello@nextory.com</span>
                            </li>
                            <li class="flex items-center gap-3 text-gray-400 text-sm">
                                <span>Jakarta, Indonesia</span>
                            </li>
                            <li class="flex items-center gap-3 text-gray-400 text-sm">
                                <span>24/7 Online</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-gray-800 mt-8 pt-6 text-center">
                <p class="text-gray-500 text-xs">
                    &copy; 2024 Nextory. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <script>
        const menuBtn = document.getElementById("menuBtn");
        const closeBtn = document.getElementById("closeBtn");
        const mobileMenu = document.getElementById("mobileMenu");
        const menuIcon = document.getElementById("menuIcon");

        function toggleMenu() {
            if (mobileMenu.classList.contains("hidden")) {
                mobileMenu.classList.remove("hidden");
                menuIcon.classList.remove("ri-menu-line");
                menuIcon.classList.add("ri-close-line");
            } else {
                mobileMenu.classList.add("hidden");
                menuIcon.classList.remove("ri-close-line");
                menuIcon.classList.add("ri-menu-line");
            }
        }

        menuBtn.addEventListener("click", toggleMenu);
        closeBtn.addEventListener("click", toggleMenu);
    </script>
</body>

</html>
