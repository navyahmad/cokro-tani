@extends('layouts.app')

@section('title', $blog->title)

@section('content')
<article class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Back Button -->
        <a href="{{ route('blog.index') }}" class="inline-flex items-center text-green-600 hover:text-green-700 mb-8 transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Blog
        </a>

        <!-- Article Header -->
        <header class="mb-8">
            <div class="text-green-600 mb-4">
                {{ $blog->published_at->format('d F Y') }}
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                {{ $blog->title }}
            </h1>
            <p class="text-xl text-gray-600">
                {{ $blog->excerpt }}
            </p>
        </header>

        <!-- Featured Image -->
        <div class="mb-12 rounded-2xl overflow-hidden bg-gray-100 h-96 flex items-center justify-center">
            @if($blog->image)
                <img src="{{ asset('storage/' . $blog->image) }}" 
                     alt="{{ $blog->title }}" 
                     class="w-full h-full object-cover">
            @else
                <svg class="w-32 h-32 text-gray-400 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                </svg>
            @endif
        </div>

        <!-- Article Content - AREA YANG BISA DISESUAIKAN -->
        <div class="blog-content">
            {!! $blog->content !!}
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-200 my-12"></div>

        <!-- Share Section -->
        <div class="text-center mb-12">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Bagikan Artikel</h3>
            <div class="flex justify-center space-x-4">
                <button class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition">
                    Share
                </button>
            </div>
        </div>
    </div>
</article>

<!-- Related Articles -->
@if($recentBlogs->count() > 0)
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Artikel Lainnya</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($recentBlogs as $relatedBlog)
            <article class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition overflow-hidden transform hover:-translate-y-2">
                <div class="h-40 bg-gray-100 flex items-center justify-center overflow-hidden">
                    @if($relatedBlog->image)
                        <img src="{{ asset('storage/' . $relatedBlog->image) }}" 
                             alt="{{ $relatedBlog->title }}" 
                             class="w-full h-full object-cover">
                    @else
                        <svg class="w-16 h-16 text-gray-400 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                        </svg>
                    @endif
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2">
                        {{ $relatedBlog->title }}
                    </h3>
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                        {{ $relatedBlog->excerpt }}
                    </p>
                    <a href="{{ route('blog.show', $relatedBlog->slug) }}" 
                       class="text-green-600 font-semibold hover:text-green-700 transition text-sm">
                        Baca Selengkapnya →
                    </a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<style>
/* STYLING UNTUK KONTEN BLOG - BISA DISESUAIKAN SESUAI KEINGINAN ANDA */
.blog-content {
    line-height: 1.7;
    color: #374151;
    font-size: 1.125rem;
}

.blog-content h2 {
    font-size: 1.875rem;
    font-weight: bold;
    color: #1f2937;
    margin-top: 2.5rem;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #10b981;
}

.blog-content h3 {
    font-size: 1.5rem;
    font-weight: bold;
    color: #374151;
    margin-top: 2rem;
    margin-bottom: 0.75rem;
}

.blog-content h4 {
    font-size: 1.25rem;
    font-weight: 600;
    color: #4b5563;
    margin-top: 1.5rem;
    margin-bottom: 0.5rem;
}

.blog-content p {
    margin-bottom: 1.5rem;
    text-align: justify;
}

.blog-content ul, .blog-content ol {
    margin-bottom: 1.5rem;
    padding-left: 1.5rem;
}

.blog-content li {
    margin-bottom: 0.5rem;
    position: relative;
}

.blog-content ul li:before {
    content: "•";
    color: #10b981;
    font-weight: bold;
    display: inline-block;
    width: 1em;
    margin-left: -1em;
}

.blog-content ol {
    counter-reset: list-counter;
}

.blog-content ol li {
    counter-increment: list-counter;
}

.blog-content ol li:before {
    content: counter(list-counter) ".";
    color: #10b981;
    font-weight: bold;
    display: inline-block;
    width: 1.5em;
    margin-left: -1.5em;
}

.blog-content strong {
    font-weight: 600;
    color: #1f2937;
}

.blog-content em {
    font-style: italic;
    color: #6b7280;
}

.blog-content blockquote {
    border-left: 4px solid #10b981;
    padding-left: 1.5rem;
    margin: 1.5rem 0;
    font-style: italic;
    color: #6b7280;
    background-color: #f9fafb;
    padding: 1.5rem;
    border-radius: 0.5rem;
}

.blog-content table {
    width: 100%;
    border-collapse: collapse;
    margin: 1.5rem 0;
}

.blog-content table th {
    background-color: #10b981;
    color: white;
    padding: 0.75rem;
    text-align: left;
    font-weight: 600;
}

.blog-content table td {
    padding: 0.75rem;
    border: 1px solid #e5e7eb;
}

.blog-content table tr:nth-child(even) {
    background-color: #f9fafb;
}

.blog-content img {
    max-width: 100%;
    height: auto;
    border-radius: 0.5rem;
    margin: 1rem 0;
}

.blog-content .highlight {
    background-color: #fffbeb;
    border-left: 4px solid #f59e0b;
    padding: 1rem;
    margin: 1rem 0;
    border-radius: 0.375rem;
}

.blog-content .info-box {
    background-color: #eff6ff;
    border-left: 4px solid #3b82f6;
    padding: 1rem;
    margin: 1rem 0;
    border-radius: 0.375rem;
}
</style>
@endsection