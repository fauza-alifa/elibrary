@extends('front.base')

@section('content')
<section class="min-h-screen">
    <!-- Image -->
    <div class="px-4 pt-24 flex justify-center">
      <img
        src="{{ asset("assets/books lg.png") }}"
        alt="books"
        class="rounded-md w-sull md:hidden"
      />
      <img
        src="{{ asset("assets/books xl.png") }}"
        alt="books"
        class="hidden rounded-md w-full md:flex"
      />
    </div>

    <!-- Heading -->
    <div class="flex items-center justify-between bg-peach px-4 mt-8">
        <h2 class="py-4 font-artifika text-3xl text-gray-800">Books</h2>
    </div>

    @forelse ($booksByCategory as $categoryName => $categoryBooks)
    <!-- {{ $categoryName }} -->
    <div class="px-4">
        <div class="pt-6">
            <h3 class="font-artifika text-2xl text-gray-800">{{ $categoryName }}</h3>
        </div>

        <div class="relative overflow-y-hidden overflow-x-auto [scrollbar-width:none] pb-4 pt-6">
            <div class="flex gap-4 w-max">
                @foreach ($categoryBooks as $book)
                <!-- Item -->
                    <div class="flex justify-center w-60 shrink-0">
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
                                <a href="{{ route('book.detail.front', $book->id) }}">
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
                @endforeach
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-10">
        <p class="text-gray-500">Belum ada buku tersedia saat ini.</p>
    </div>
    @endforelse
</section>
@endsection