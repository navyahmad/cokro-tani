@extends('layouts.admin')

@section('title', 'Edit Blog')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <!-- Judul -->
            <div class="mb-6">
                <label for="title" class="block text-gray-700 font-semibold mb-2">Judul Blog</label>
                <input type="text" name="title" id="title" value="{{ old('title', $blog->title) }}" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('title') border-red-500 @enderror">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Ringkasan -->
            <div class="mb-6">
                <label for="excerpt" class="block text-gray-700 font-semibold mb-2">Ringkasan</label>
                <textarea name="excerpt" id="excerpt" rows="3" required
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('excerpt') border-red-500 @enderror">{{ old('excerpt', $blog->excerpt) }}</textarea>
                @error('excerpt')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Konten dengan Quill Editor -->
            <div class="mb-6">
                <label for="content" class="block text-gray-700 font-semibold mb-2">Konten</label>
                
                <!-- Quill Editor Container -->
                <div id="editor-container" style="height: 400px; margin-bottom: 10px;">
                    {!! old('content', $blog->content) !!}
                </div>
                
                <!-- Hidden textarea untuk form submission -->
                <textarea name="content" id="content" style="display:none;" required>{{ old('content', $blog->content) }}</textarea>
                
                @error('content')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-gray-600 text-sm mt-2">Gunakan toolbar di atas untuk memformat teks (tebal, miring, list, dll)</p>
            </div>

            <!-- Upload Gambar -->
            <div class="mb-6">
                <label for="image" class="block text-gray-700 font-semibold mb-2">Gambar</label>

                <div class="mb-4">
                    <p class="text-gray-600 text-sm mb-2">Gambar saat ini:</p>
                    <img id="preview-image" 
                         src="{{ $blog->image ? asset('storage/' . $blog->image) : '' }}" 
                         alt="{{ $blog->title }}" 
                         class="w-48 h-32 object-cover rounded-lg shadow border border-gray-200">
                </div>

                <input type="file" name="image" id="image" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('image') border-red-500 @enderror"
                       accept="image/*">
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-gray-600 text-sm mt-2">Biarkan kosong jika tidak ingin mengganti gambar.</p>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 mt-6">
                <button type="submit" 
                    class="flex-1 bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 transition font-semibold w-full shadow-md">
                    Update Blog
                </button>

                <a href="{{ route('admin.blogs.index') }}" 
                class="flex-1 bg-gray-300 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-400 transition font-semibold text-center w-full shadow-md">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>

<!-- Include Quill CSS & JS -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

<script>
// Inisialisasi Quill Editor
var quill = new Quill('#editor-container', {
    theme: 'snow',
    modules: {
        toolbar: [
            ['bold', 'italic', 'underline'],
            [{ 'header': [1, 2, 3, false] }],
            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
            ['link', 'blockquote'],
            ['clean']
        ]
    },
    placeholder: 'Tulis konten blog Anda di sini...',
});

// Sync dengan textarea untuk form submission
quill.on('text-change', function() {
    document.getElementById('content').value = quill.root.innerHTML;
});

// Juga sync sebelum form submit
document.querySelector('form').addEventListener('submit', function(e) {
    document.getElementById('content').value = quill.root.innerHTML;
});

// Preview Gambar Baru
document.getElementById('image').addEventListener('change', function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('preview-image');
    if (file) {
        preview.src = URL.createObjectURL(file);
    }
});
</script>
@endsection