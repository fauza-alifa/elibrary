@extends('front.base')

@section('content')

    <body class="font-sansmono">
        <!-- Detail -->
        <section class="pt-32 pb-20 px-4 max-w-7xl mx-auto">
            <!-- Back Button -->
            <a href="{{ route('welcome') }}"
                class="inline-flex items-center gap-2 text-gray-600 hover:text-turqoise transition-colors mb-8">
                <i class="ri-arrow-left-line"></i>
                <span>Back to Home</span>
            </a>

            <div class="flex flex-col lg:flex-row gap-12">
                <!-- Book Cover -->
                <div class="lg:w-1/3">
                    <div class="bg-peach/20 rounded-2xl p-6">
                        <img src="{{ asset('storage/' . $book->cover) }}" alt="Book Cover"
                            class="w-full rounded-xl shadow-lg" />
                    </div>
                </div>

                <!-- Book Info -->
                <div class="lg:w-2/3">
                    <h1 class="font-artifika text-4xl text-gray-800 mb-2">
                        {{ $book->title }}
                    </h1>
                    <p class="text-gray-500 mb-4">
                        by <span class="font-semibold text-gray-700">{{ $book->author }}</span>
                    </p>

                    <!-- Category Badge -->
                    <div class="mb-4">
                        <span class="bg-turqoise text-white px-3 py-1 rounded-lg text-sm">{{ $book->category->name }}</span>
                    </div>

                    <!-- Description -->
                    <div class="mb-6">
                        <h3 class="font-bold text-gray-800 mb-2">Description</h3>
                        <p class="text-gray-600 leading-relaxed">
                            {{ $book->description }}
                        </p>
                    </div>

                    <!-- Book Details -->
                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <div class="border border-gray-200 rounded-lg p-3">
                            <p class="text-gray-500 text-sm">Publisher</p>
                            <p class="font-semibold text-gray-800">{{ $book->publisher }}</p>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-3">
                            <p class="text-gray-500 text-sm">Year</p>
                            <p class="font-semibold text-gray-800">{{ $book->year }}</p>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-3">
                            <p class="text-gray-500 text-sm">Stock</p>
                            <p class="font-semibold text-gray-800">
                                @if ($book->stock > 0)
                                    <div
                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold font-sora bg-green-500/10 border border-green-500/25 text-green-400">
                                        <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse-dot"></span>
                                        Tersedia {{ $book->stock }} stok
                                    </div>
                                @else
                                    <div
                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold font-sora bg-red-500/10 border border-red-500/25 text-red-400">
                                        <span class="w-2 h-2 rounded-full bg-red-400 animate-pulse-dot"></span>
                                        Stok Habis
                                    </div>
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-4">
                        <button id="borrowBtn"
                            class="bg-turqoise text-white px-8 py-3 rounded-xl hover:scale-105 transition-all duration-300 flex-1">
                            Borrow
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Modal -->
        @if ($book->stock > 0)
            <div id="borrowModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50">
                <div class="bg-white rounded-2xl w-full max-w-sm mx-4">
                    <!-- Header -->
                    <div class="flex justify-between items-center p-5 border-b">
                        <h2 class="font-artifika text-xl">Borrow Book</h2>
                    </div>

                    <!-- Form -->
                    <form action="{{ route('book.borrow.front', $book->id) }}" method="POST" id="borrowForm"
                        class="p-5 space-y-4">
                        @csrf

                        <label class="block text-gray-700 font-semibold mb-2">
                            Full Name
                        </label>
                        <input type="text" name="name" id="fullName" placeholder="Full Name"
                            class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-turqoise" />
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror

                        <label class="block text-gray-700 font-semibold mb-2">
                            Phone
                        </label>
                        <div class="flex gap-2">
                            <input type="tel" name="phone" id="whatsapp" placeholder="081234567890"
                                class="flex-1 px-4 py-3 border rounded-xl focus:outline-none focus:border-turqoise" />
                        </div>
                        @error('phone')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror

                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">
                                Borrow Duration
                            </label>
                            <select id="duration" name="duration"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-turqoise focus:outline-none transition-all duration-300 bg-white">
                                <option value="" disabled selected>Select duration</option>
                                <option value="3">3 days</option>
                                <option value="7">7 days (1 week)</option>
                                <option value="14">14 days (2 weeks)</option>
                            </select>
                        </div>

                        <button type="submit"
                            class="w-full bg-turqoise text-white py-3 rounded-xl hover:scale-105 transition">
                            Borrow
                        </button>
                    </form>

                    <!-- Tombol Close -->
                    <div class="p-5 pt-0">
                        <button id="closeModalBtn"
                            class="w-full bg-gray-100 text-gray-600 py-3 rounded-xl hover:bg-gray-200 transition">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        @else
            <p>Stok buku habis</p>
        @endif

        {{-- Alert --}}
        @if (session('borrow_success'))
            <!-- Success -->
            <div id="successModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
                <div class="bg-white rounded-2xl w-full max-w-sm mx-4">
                    <!-- Header -->
                    <div class="flex justify-between items-center p-5 border-b">
                        <div class="flex items-center gap-3">
                            <h2 class="font-artifika text-xl text-gray-800">Success!</h2>
                        </div>
                    </div>

                    <!-- Message -->
                    <div class="p-5 text-center">
                        <p class="text-gray-600">
                            Thank You for Borrowing Book from This Library
                        </p>
                    </div>

                    <!-- Borrowing Code -->
                    <div class="mx-5 mb-4 p-4 bg-peach/30 rounded-xl text-center border border-peach">
                        <p class="text-gray-500 text-sm mb-1">Borrowing Code</p>
                        <p class="font-black text-gray-800 text-xl tracking-wider">
                            {{ session('borrow_code') }}
                        </p>
                    </div>

                    <!-- Details -->
                    <div class="mx-5 space-y-3">
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <h4 class="text-gray-500 text-sm">Name</h4>
                            <p class="font-semibold text-gray-800">{{ session('borrow_name') }}</p>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <h4 class="text-gray-500 text-sm">Phone</h4>
                            <p class="font-semibold text-gray-800">{{ session('borrow_phone') }}</p>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <h4 class="text-gray-500 text-sm">Duration</h4>
                            <p class="font-semibold text-gray-800">{{ session('borrow_duration') }} Days</p>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <h4 class="text-gray-500 text-sm">Return Date</h4>
                            <p class="font-semibold text-turqoise">{{ session('borrow_return') }}</p>
                        </div>
                    </div>

                    <!-- Close Button -->
                    <div class="p-5 pt-6">
                        <button id="closeSuccessBtn"
                            class="w-full bg-turqoise text-white py-3 rounded-xl hover:scale-105 transition-all duration-300">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <script>
            const modal = document.getElementById("borrowModal");
            const form = document.getElementById("borrowForm");
            const closeModalBtn = document.getElementById("closeModalBtn"); // ← perbaiki ini
            const borrowBtn = document.getElementById("borrowBtn");

            function openModal() {
                modal.classList.remove("hidden");
                modal.classList.add("flex");
            }

            function closeModal() {
                modal.classList.add("hidden");
                modal.classList.remove("flex");
                if (form) form.reset();
            }

            if (closeModalBtn) {
                closeModalBtn.addEventListener("click", closeModal);
            }

            if (borrowBtn) {
                borrowBtn.addEventListener("click", openModal);
            }
        </script>

        <script>
            const success = document.getElementById("successModal");
            const closeBtn = document.getElementById("closeSuccessBtn");

            function tutup() {
                success.style.display = "none";
            }

            closeBtn.onclick = tutup;
            success.onclick = function(e) {
                if (e.target === success) tutup();
            };
        </script>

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
    @endsection
