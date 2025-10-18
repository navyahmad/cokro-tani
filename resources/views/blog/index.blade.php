@extends('layouts.app')

@section('title', 'Blog')

@section('content')
<!-- Header -->
<section class="relative bg-gradient-to-r from-green-700 to-green-600 py-20 overflow-hidden">
    <!-- Background gambar dengan overlay -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('storage/home/bghijau.jpg') }}" 
             alt="Agriculture" 
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-green-900/80 to-green-600/60"></div>
    </div>
    
    <!-- Konten yang sudah ada - TIDAK BERUBAH -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h1 class="text-5xl font-bold text-white mb-4">Blog & Artikel</h1>
        <p class="text-xl text-green-50">Informasi terkini seputar pertanian dan pupuk</p>
    </div>
</section>

<!-- Blog Grid -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($blogs as $blog)
            <article class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition overflow-hidden transform hover:-translate-y-2">
                
                {{-- Bagian gambar --}}
                <div class="h-48 w-full overflow-hidden">
                    @if($blog->image)
                        <img src="{{ asset('storage/' . $blog->image) }}" 
                             alt="{{ $blog->title }}" 
                             class="w-full h-48 object-cover">
                    @else
                        <div class="h-48 bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center">
                            <svg class="w-20 h-20 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z">
                                </path>
                            </svg>
                        </div>
                    @endif
                </div>

                {{-- Konten --}}
                <div class="p-6">
                    <div class="text-sm text-green-600 mb-2">
                        {{ $blog->published_at->format('d M Y') }}
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2">
                        {{ $blog->title }}
                    </h2>
                    <p class="text-gray-600 mb-4 line-clamp-3">
                        {{ $blog->excerpt }}
                    </p>
                    <a href="{{ route('blog.show', $blog->slug) }}" 
                       class="inline-flex items-center text-green-600 font-semibold hover:text-green-700 transition">
                        Read More
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $blogs->links() }}
        </div>
    </div>
</section>
@endsection
