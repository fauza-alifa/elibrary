@extends('front.base')

@section('content')
    <section class="min-h-screen">
        <!-- Hero -->
        <div>
            <!-- Hero Image -->
            <div class="px-4 pt-24 flex justify-center">
                <img src="{{ asset('assets/books 1.png') }}" alt="books" class="rounded-md w-96 md:hidden" />
                <img src="{{ asset('assets/books lg.png') }}" alt="books" class="hidden rounded-md w-full md:flex" />
            </div>

            <!-- Title Section -->
            <div class="py-6 text-center">
                <h1 class="py-4 font-artifika bg-peach text-7xl">Nextory</h1>
            </div>

            <!-- Quote -->
            <div class="px-6 md:px-0 text-center">
                <p class="text-gray-500 text-lg md:max-w-md lg:max-w-lg mx-auto">
                    “Turn the page.<br />Step into your next story.”
                </p>
            </div>

            <!-- Button -->
            <div class="flex justify-center gap-4 mt-5 px-12">
                <div class="text-center">
                    <a href="{{ route('all-books') }}">
                        <button
                            class="bg-turqoise text-white px-12 py-3 rounded-xl transition-all duration-300 ease-in-out hover:cursor-pointer hover:scale-105 hover:bg-black">
                            Browse Book
                        </button>
                    </a>
                </div>
                <div class="text-center">
                    <a href="#how">
                        <button
                            class="bg-black text-white px-12 py-3 rounded-xl transition-all duration-300 ease-in-out hover:cursor-pointer hover:scale-105 hover:bg-turqoise">
                            How to Borrow
                        </button>
                    </a>
                </div>
            </div>

            <!-- Stats -->
            <div class="flex justify-around mt-8 text-center pb-10">
                <div>
                    <p class="text-2xl font-bold text-gray-800">100+</p>
                    <p class="text-gray-500">Books</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-800">12</p>
                    <p class="text-gray-500">Categories</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-800">80+</p>
                    <p class="text-gray-500">Users</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Books -->
    <section id="books" class="min-h-screen">
        <!-- Heading -->
        <div class="flex items-center justify-between bg-peach px-4">
            <h2 class="py-4 font-artifika text-3xl text-gray-800">Books</h2>
        </div>

        <div class="px-4 py-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse ($books as $book)
                    <!-- Item -->
                    <div class="flex justify-center">
                        <div class="relative group w-60">
                            <div
                                class="absolute w-100 h-70 bg-turqoise/20 rounded-2xl -z-50 -left-20 top-5 md:w-75 md:h-60 md:-left-7.5 md:top-10 lg:hidden">
                            </div>
                            <div>
                                <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                                    class="w-60 h-80 rounded-xl transition-all duration-300 ease-in-out group-hover:scale-105 object-cover" />
                            </div>

                            <!-- Read Button -->
                            <div
                                class="absolute inset-0 opacity-0 flex items-center justify-center transition-all duration-300 ease-in-out group-hover:opacity-100">
                                <<a href="{{ route('book.detail.front', $book->id) }}">
                                    <button
                                        class="bg-black text-white px-6 py-2.5 rounded-lg transition-all duration-500 ease-in-out delay-100 hover:cursor-pointer hover:bg-turqoise hover:scale-110 hover:shadow-lg">
                                        Read
                                    </button>
                                </a>
                            </div>

                            <!-- Description Hover -->
                            <div
                                class="px-4 py-4 absolute opacity-0 w-56 h-28 bg-black rounded-lg left-1.5 -bottom-5 transition-all duration-500 ease-in-out delay-100 group-hover:block group-hover:opacity-100 group-hover:-translate-y-1">
                                <h3 class="text-white text-sm font-semibold truncate">{{ $book->title }}</h3>
                                <h4 class="text-peach font-bold text-sm">{{ $book->author }}</h4>
                                <h4 class="bg-turqoise text-white px-1 rounded-sm text-xs inline-block mt-1">
                                    {{ $book->category->name }}</h4>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-10">
                        <p class="text-gray-500">Belum ada buku terbaru saat ini. Cek kembali nanti!</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="px-4 py-6 flex justify-center">
            <a href="{{ route('all-books') }}">
                <button
                    class="bg-turqoise text-white px-12 py-3 rounded-xl transition-all duration-300 ease-in-out hover:cursor-pointer hover:scale-105">
                    See More
                </button>
            </a>
        </div>

        <!-- Categories -->
        <div id="categories" class="py-4">
            <!-- Heading -->
            <div class="items-center justify-between bg-turqoise px-4">
                <h2 class="py-4 font-artifika text-3xl text-center text-white">
                    Categories
                </h2>
                <div class="py-4 overflow-x-auto [scrollbar-width:none]">
                    <div class="flex gap-4 justify-items-center">
                        <!-- Category -->
                        <div>
                            <p class="px-4 py-2 h-10 bg-peach rounded-xl">Fiction</p>
                        </div>
                        <!-- Category -->
                        <div>
                            <p class="px-4 py-2 w-35 h-10 bg-peach rounded-xl">
                                Non-Fiction
                            </p>
                        </div>
                        <!-- Category -->
                        <div>
                            <p class="px-4 py-2 h-10 bg-peach rounded-xl">Education</p>
                        </div>
                        <!-- Category -->
                        <div>
                            <p class="px-4 py-2 h-10 bg-peach rounded-xl">Religion</p>
                        </div>
                        <!-- Category -->
                        <div>
                            <p class="px-4 py-2 h-10 bg-peach rounded-xl">History</p>
                        </div>
                        <!-- Category -->
                        <div>
                            <p class="px-4 py-2 w-57 h-10 bg-peach rounded-xl">
                                Science & Technology
                            </p>
                        </div>
                        <!-- Category -->
                        <div>
                            <p class="px-4 py-2 w-47 h-10 bg-peach rounded-xl">
                                Self Development
                            </p>
                        </div>
                        <!-- Category -->
                        <div>
                            <p class="px-4 py-2 h-10 bg-peach rounded-xl">Biography</p>
                        </div>
                        <!-- Category -->
                        <div>
                            <p class="px-4 py-2 w-47 h-10 bg-peach rounded-xl">
                                Art & Creativity
                            </p>
                        </div>
                        <!-- Category -->
                        <div>
                            <p class="px-4 py-2 w-52 h-10 bg-peach rounded-xl">
                                Health & Lifestyle
                            </p>
                        </div>
                        <!-- Category -->
                        <div>
                            <p class="px-4 py-2 h-10 bg-peach rounded-xl">Teen</p>
                        </div>
                        <!-- Category -->
                        <div>
                            <p class="px-4 py-2 h-10 bg-peach rounded-xl">Environment</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How to Borrow -->
    <section id="how" class="min-h-screen">
        <!-- Heading -->
        <div class="flex items-center justify-between bg-peach px-4">
            <h2 class="py-4 font-artifika text-3xl text-gray-800">
                How to Borrow a Book
            </h2>
        </div>

        <div class="px-4 py-12 max-w-3xl mx-auto">
            <!-- Timeline Container -->
            <div class="relative">
                <!-- Vertical -->
                <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-turqoise/50"></div>

                <!-- Step 1 -->
                <div class="relative flex gap-6 mb-12 group">
                    <div class="relative z-10">
                        <div
                            class="w-16 h-16 bg-turqoise rounded-full flex items-center justify-center group-hover:scale-110 transition-all duration-300">
                            <i class="ri-search-line text-2xl text-peach"></i>
                        </div>
                    </div>
                    <div class="flex-1 pt-2">
                        <div class="bg-white rounded-xl p-5 border-2 border-turqoise transition-all duration-300">
                            <h3 class="font-semibold text-lg mt-1 text-gray-800">
                                Choose a book
                            </h3>
                            <p class="text-gray-500 mt-2">
                                Use the search bar or browse categories to find a book.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="relative flex gap-6 mb-12 group">
                    <div class="relative z-10">
                        <div
                            class="w-16 h-16 bg-turqoise rounded-full flex items-center justify-center group-hover:scale-110 transition-all duration-300">
                            <i class="ri-book-3-line text-2xl text-peach"></i>
                        </div>
                    </div>
                    <div class="flex-1 pt-2">
                        <div class="bg-white rounded-xl p-5 border-2 border-turqoise transition-all duration-300">
                            <h3 class="font-semibold text-lg mt-1 text-gray-800">
                                Check Availability
                            </h3>
                            <p class="text-gray-500 mt-2">
                                Make sure the book is available to borrow.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="relative flex gap-6 mb-12 group">
                    <div class="relative z-10">
                        <div
                            class="w-16 h-16 bg-turqoise rounded-full flex items-center justify-center group-hover:scale-110 transition-all duration-300">
                            <i class="ri-checkbox-circle-line text-2xl text-peach"></i>
                        </div>
                    </div>
                    <div class="flex-1 pt-2">
                        <div class="bg-white rounded-xl p-5 border-2 border-turqoise transition-all duration-300">
                            <h3 class="font-semibold text-lg mt-1 text-gray-800">
                                Confirm Borrowing
                            </h3>
                            <p class="text-gray-500 mt-2">
                                Press the Borrow button then Confirm to add the book to your
                                library.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="relative flex gap-6 group">
                    <div class="relative z-10">
                        <div
                            class="w-16 h-16 bg-turqoise rounded-full flex items-center justify-center group-hover:scale-110 transition-all duration-300">
                            <i class="ri-book-open-line text-2xl text-peach"></i>
                        </div>
                    </div>
                    <div class="flex-1 pt-2">
                        <div class="bg-white rounded-xl p-5 border-2 border-turqoise transition-all duration-300">
                            <h3 class="font-semibold text-lg mt-1 text-gray-800">
                                Start Reading
                            </h3>
                            <p class="text-gray-500 mt-2">
                                Open My Library and start reading your book.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Us -->
    <section id="about" class="min-h-screen">
        <!-- Heading -->
        <div class="flex items-center justify-between bg-peach px-4">
            <h2 class="py-4 font-artifika text-3xl text-gray-800">About Us</h2>
        </div>

        <!-- Description -->
        <div class="px-4 py-12 max-w-7xl mx-auto">
            <!-- Grid untuk Modern Library & Why Choose Us -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Modern Library Section -->
                <div
                    class="bg-white rounded-2xl border-2 border-turqoise/50 p-8 transition-all duration-300 hover:border-turqoise h-full">
                    <div class="flex items-center gap-3 mb-4">
                        <h3 class="font-artifika text-3xl text-gray-800">
                            Modern Library
                        </h3>
                    </div>
                    <p class="text-gray-600 leading-relaxed text-base">
                        Nextory is a modern e-library designed to make reading simple,
                        accessible, and enjoyable for everyone. We provide a curated
                        collection of books across various categories—from education and
                        self-development to fiction and beyond. Our goal is to create a
                        space where knowledge is easy to reach and stories are always
                        within your fingertips. With a clean and user-friendly experience,
                        Nextory helps you discover, borrow, and read anytime, anywhere.
                    </p>
                </div>

                <!-- Why Choose Us? -->
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <h3 class="font-artifika text-2xl text-gray-800">
                            Why Choose Us?
                        </h3>
                    </div>
                    <!-- Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Card 1 -->
                        <div
                            class="bg-white rounded-xl border-2 border-turqoise/50 p-5 hover:border-turqoise transition-all duration-300 group">
                            <div class="flex items-start gap-4">
                                <div>
                                    <h4 class="font-semibold text-gray-800 text-lg mb-2">
                                        Easy Access
                                    </h4>
                                    <p class="text-gray-500 text-sm leading-relaxed">
                                        Find and borrow books anytime with just a few clicks.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <!-- Card 2 -->
                        <div
                            class="bg-white rounded-xl border-2 border-turqoise/50 p-5 hover:border-turqoise transition-all duration-300 group">
                            <div class="flex items-start gap-4">
                                <div>
                                    <h4 class="font-semibold text-gray-800 text-lg mb-2">
                                        Wide Collection
                                    </h4>
                                    <p class="text-gray-500 text-sm leading-relaxed">
                                        Thousands of books from various genres and categories.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <!-- Card 3 -->
                        <div
                            class="bg-white rounded-xl border-2 border-turqoise/50 p-5 hover:border-turqoise transition-all duration-300 group">
                            <div class="flex items-start gap-4">
                                <div>
                                    <h4 class="font-semibold text-gray-800 text-lg mb-2">
                                        User Friendly
                                    </h4>
                                    <p class="text-gray-500 text-sm leading-relaxed">
                                        Simple and intuitive interface for all ages.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <!-- Card 4 -->
                        <div
                            class="bg-white rounded-xl border-2 border-turqoise/50 p-5 hover:border-turqoise transition-all duration-300 group">
                            <div class="flex items-start gap-4">
                                <div>
                                    <h4 class="font-semibold text-gray-800 text-lg mb-2">
                                        Anytime, Anywhere
                                    </h4>
                                    <p class="text-gray-500 text-sm leading-relaxed">
                                        Access your library on any device, online or offline.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews -->
    <section class="min-h-screen">
        <!-- Heading -->
        <div class="flex items-center justify-between bg-peach px-4">
            <h2 class="py-4 font-artifika text-3xl text-gray-800">Reviews</h2>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 gap-10 px-4 py-10 md:grid-cols-2 lg:grid-cols-3">
            <!-- Card -->
            <div
                class="relative w-100 h-50 bg-peach rounded-lg mx-auto transition-all duration-300 ease-in-out group hover:scale-105 flex flex-col">
                <!-- Stars -->
                <div class="flex px-4 py-4">
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                </div>
                <!-- Photo -->
                <div class="absolute w-18 h-18 bg-black rounded-full right-5 -top-5">
                    <img src="" class="rounded-full" alt="" />
                </div>
                <!-- Description -->
                <div class="px-4 flex-1">
                    <p class="text-gray-700">
                        "Clean design and very easy to use. Finding books feels
                        effortless."
                    </p>
                </div>
                <!-- Name -->
                <p
                    class="text-right px-4 pb-4 transition-all duration-700 ease-in-out group-hover:font-bold text-gray-600">
                    -Alya, Student
                </p>
            </div>
            <!-- Card -->
            <div
                class="relative w-100 h-50 bg-peach rounded-lg mx-auto transition-all duration-300 ease-in-out group hover:scale-105 flex flex-col">
                <!-- Stars -->
                <div class="flex px-4 py-4">
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                </div>
                <!-- Photo -->
                <div class="absolute w-18 h-18 bg-black rounded-full right-5 -top-5">
                    <img src="" class="rounded-full" alt="" />
                </div>
                <!-- Description -->
                <div class="px-4 flex-1">
                    <p class="text-gray-700">
                        "Nextory makes reading more accessible and enjoyable anytime."
                    </p>
                </div>
                <!-- Name -->
                <p
                    class="text-right px-4 pb-4 transition-all duration-700 ease-in-out group-hover:font-bold text-gray-600">
                    -Daniel, Teacher
                </p>
            </div>
            <!-- Card -->
            <div
                class="relative w-100 h-50 bg-peach rounded-lg mx-auto transition-all duration-300 ease-in-out group hover:scale-105 flex flex-col">
                <!-- Stars -->
                <div class="flex px-4 py-4">
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                </div>
                <!-- Photo -->
                <div class="absolute w-18 h-18 bg-black rounded-full right-5 -top-5">
                    <img src="" class="rounded-full" alt="" />
                </div>
                <!-- Description -->
                <div class="px-4 flex-1">
                    <p class="text-gray-700">
                        "I love how organized the categories are. Everything is easy to
                        find."
                    </p>
                </div>
                <!-- Name -->
                <p
                    class="text-right px-4 pb-4 transition-all duration-700 ease-in-out group-hover:font-bold text-gray-600">
                    -Nadya, University Student
                </p>
            </div>
            <!-- Card -->
            <div
                class="relative w-100 h-50 bg-peach rounded-lg mx-auto transition-all duration-300 ease-in-out group hover:scale-105 flex flex-col">
                <!-- Stars -->
                <div class="flex px-4 py-4">
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                </div>
                <!-- Photo -->
                <div class="absolute w-18 h-18 bg-black rounded-full right-5 -top-5">
                    <img src="" class="rounded-full" alt="" />
                </div>
                <!-- Description -->
                <div class="px-4 flex-1">
                    <p class="text-gray-700">
                        "Simple, modern, and efficient. A great digital library
                        experience."
                    </p>
                </div>
                <!-- Name -->
                <p
                    class="text-right px-4 pb-4 transition-all duration-700 ease-in-out group-hover:font-bold text-gray-600">
                    -Ana, Writer
                </p>
            </div>
            <!-- Card -->
            <div
                class="relative w-100 h-50 bg-peach rounded-lg mx-auto transition-all duration-300 ease-in-out group hover:scale-105 flex flex-col">
                <!-- Stars -->
                <div class="flex px-4 py-4">
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                </div>
                <!-- Photo -->
                <div class="absolute w-18 h-18 bg-black rounded-full right-5 -top-5">
                    <img src="" class="rounded-full" alt="" />
                </div>
                <!-- Description -->
                <div class="px-4 flex-1">
                    <p class="text-gray-700">
                        "The interface is smooth and comfortable for long reading
                        sessions."
                    </p>
                </div>
                <!-- Name -->
                <p
                    class="text-right px-4 pb-4 transition-all duration-700 ease-in-out group-hover:font-bold text-gray-600">
                    -Bryan, Journalist
                </p>
            </div>
            <!-- Card -->
            <div
                class="relative w-100 h-50 bg-peach rounded-lg mx-auto transition-all duration-300 ease-in-out group hover:scale-105 flex flex-col">
                <!-- Stars -->
                <div class="flex px-4 py-4">
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                    <i
                        class="ri-star-s-fill text-turqoise text-2xl transition-all duration-2000 ease-in-out group-hover:rotate-360"></i>
                </div>
                <!-- Photo -->
                <div class="absolute w-18 h-18 bg-black rounded-full right-5 -top-5">
                    <img src="" class="rounded-full" alt="" />
                </div>
                <!-- Description -->
                <div class="px-4 flex-1">
                    <p class="text-gray-700">
                        "A well-designed platform that truly supports digital learning."
                    </p>
                </div>
                <!-- Name -->
                <p
                    class="text-right px-4 pb-4 transition-all duration-700 ease-in-out group-hover:font-bold text-gray-600">
                    -Lexi, Librarian
                </p>
            </div>

        </div>
    </section>

    <!-- Ready to Start? -->
    <section class="px-4 py-6 min-h-screen bg-turqoise">
        <!-- Heading -->
        <div class="flex items-center justify-between px-4">
            <h2 class="py-4 font-artifika text-3xl text-white">Ready to Start?</h2>
        </div>

        <div class="px-4 py-6">
            <img src="{{ asset('assets/Word.png') }}" alt="" />
        </div>

        <!-- Grid -->
        <div class="flex items-center justify-between gap-8 mt-12 px-8">
            <div class="w-18 h-85 bg-peach rounded-lg"></div>
            <div class="hidden w-18 h-85 bg-peach rounded-lg md:flex"></div>
            <div class="hidden w-18 h-85 bg-peach rounded-lg lg:flex"></div>
            <a href="all-books.html">
                <button
                    class="w-18 h-85 bg-peach rounded-xl hover:scale-105 transition-all duration-300 text-gray-700 font-medium">
                    B <br />
                    R <br />
                    O <br />
                    W <br />
                    S <br />
                    E <br />
                    <br />
                    B <br />
                    O <br />
                    O <br />
                    K
                </button>
            </a>
            <a href="#how">
                <button
                    class="w-18 h-85 bg-peach rounded-xl hover:scale-105 transition-all duration-300 text-gray-700 font-medium">
                    H <br />
                    O <br />
                    W <br />
                    <br />
                    T <br />
                    O <br />
                    <br />
                    B <br />
                    O <br />
                    R <br />
                    R <br />
                    O <br />
                    W
                </button>
            </a>
            <a href="{{ route('login') }}">
                <button
                    class="w-18 h-85 bg-peach rounded-xl hover:scale-105 transition-all duration-300 text-gray-700 font-medium">
                    L <br />
                    O <br />
                    G <br />
                    I <br />
                    N <br />
                    <br />
                    A <br />
                    D <br />
                    M <br />
                    I <br />
                    N
                </button>
            </a>
            <div class="hidden w-18 h-85 bg-peach rounded-lg lg:flex"></div>
            <div class="hidden w-18 h-85 bg-peach rounded-lg md:flex"></div>
            <div class="w-18 h-85 bg-peach rounded-lg"></div>
        </div>
    </section>

    <!-- Contact -->
    <section>
        <!-- Heading -->
        <div class="flex items-center justify-between bg-peach px-4">
            <h2 class="py-4 font-artifika text-3xl text-gray-800">Locate us!</h2>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2">
            <div class="grid grid-cols-1 px-4 py-6 gap-4 md:grid-cols-2">
                <div class="px-4 py-2 rounded-xl border-2 h-40 border-turqoise/50">
                    <h4 class="text-lg font-bold border-b text-gray-800">Address:</h4>
                    <p class="text-sm pt-2 text-gray-600">
                        Library Room, 1st Floor, Main Building Knowledge Avenue No. 25
                        Bogor, West Java 918273 Indonesia
                    </p>
                </div>
                <div class="px-4 py-2 rounded-xl border-2 h-40 border-turqoise/50">
                    <h4 class="text-lg font-bold border-b text-gray-800">
                        Operational Hour
                    </h4>
                    <p class="text-sm pt-2 text-gray-600">
                        Monday - Friday: 07.30 - 15.30 WIB <br />Saturday: 08.00 - 12.00
                        WIB <br />Sunday & Holiday: Closed
                    </p>
                </div>
                <div class="px-4 py-2 rounded-xl border-2 h-40 border-turqoise/50">
                    <h4 class="text-lg font-bold border-b text-gray-800">Contact:</h4>
                    <p class="text-sm pt-2 text-gray-600">
                        Whatsapp: 0898-2345-7611 <br />
                        Email: nextory@gmail.com
                    </p>
                </div>
                <div class="px-4 py-2 rounded-xl border-2 h-40 border-turqoise/50">
                    <h4 class="text-lg font-bold border-b text-gray-800">
                        Borrowing Requirements:
                    </h4>
                    <ul class="pt-2">
                        <li class="text-sm flex items-start gap-3 group text-gray-600">
                            <i class="ri-information-line text-turqoise text-lg"></i>
                            <span>Users must fill in their personal data.</span>
                        </li>
                        <li class="text-sm flex items-start gap-3 group text-gray-600">
                            <i class="ri-information-line text-turqoise text-lg"></i>
                            <span>Books can only be borrowed if they are available.</span>
                        </li>
                        <li class="text-sm flex items-start gap-3 group text-gray-600">
                            <i class="ri-information-line text-turqoise text-lg"></i>
                            <span>User return books on time.</span>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- See in Maps -->
            <div class="px-4 py-8">
                <div class="bg-white rounded-xl border-2 border-turqoise/30 p-6 mx-auto">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-turqoise rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="ri-map-pin-line text-white text-2xl"></i>
                        </div>
                        <h4 class="font-artifika text-2xl text-gray-800 mb-1">
                            School Library
                        </h4>
                        <p class="text-gray-500 text-sm mb-4">Main Building, 1st Floor</p>
                        <div class="flex items-center justify-center gap-2 text-sm text-gray-500 mb-4">
                            <span>Knowledge Avenue No. 25, Bogor</span>
                        </div>
                        <a href="#"
                            class="inline-flex items-center justify-center gap-2 w-full bg-turqoise text-white px-6 py-3 rounded-lg hover:scale-105 transition-all duration-300">
                            <i class="ri-map-pin-line"></i>
                            <span>Open in Maps</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
