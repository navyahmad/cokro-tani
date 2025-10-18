@extends('layouts.admin')

@section('title', 'Tambah Blog')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- Judul -->
            <div class="mb-6">
                <label for="title" class="block text-gray-700 font-semibold mb-2">Judul Blog</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('title') border-red-500 @enderror">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Ringkasan -->
            <div class="mb-6">
                <label for="excerpt" class="block text-gray-700 font-semibold mb-2">Ringkasan</label>
                <textarea name="excerpt" id="excerpt" rows="3" required
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('excerpt') border-red-500 @enderror">{{ old('excerpt') }}</textarea>
                @error('excerpt')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Konten -->
            <!-- Ganti textarea biasa dengan Quill editor -->
            <div class="mb-6">
                <label for="content" class="block text-gray-700 font-semibold mb-2">Konten</label>
                
                <!-- Container untuk Quill editor -->
                <div id="editor-container" style="height: 400px; margin-bottom: 10px;"></div>
                
                <!-- Textarea hidden untuk form submission -->
                <textarea name="content" id="content" style="display:none;" required>{{ old('content') }}</textarea>
                
                @error('content')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                <p class="text-gray-600 text-sm mt-2">Gunakan toolbar di atas untuk formatting teks</p>
            </div>

            <!-- Upload Gambar -->
            <div class="mb-6">
                <label for="image" class="block text-gray-700 font-semibold mb-2">Gambar</label>

                <!-- Preview image (kosong dulu, nanti muncul saat file dipilih) -->
                <div class="mb-4 hidden" id="preview-container">
                    <p class="text-gray-600 text-sm mb-2">Pratinjau gambar:</p>
                    <img id="preview-image" class="w-48 h-32 object-cover rounded-lg shadow">
                </div>

                <input type="file" name="image" id="image" 
                       accept="image/*"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent @error('image') border-red-500 @enderror">
                @error('image')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            
            <div class="flex flex-col sm:flex-row gap-4 mt-6">
                <button type="submit" 
                    class="flex-1 bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 transition font-semibold w-full shadow-md">
                    Simpan
                </button>

                <a href="{{ route('admin.blogs.index') }}" 
                class="flex-1 bg-gray-300 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-400 transition font-semibold text-center w-full shadow-md">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>

<!-- JavaScript Preview Gambar -->

<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    document.getElementById('image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const previewContainer = document.getElementById('preview-container');
        const previewImage = document.getElementById('preview-image');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewContainer.classList.remove('hidden');
                previewImage.src = e.target.result;
            }
            reader.readAsDataURL(file);
        } else {
            previewContainer.classList.add('hidden');
            previewImage.src = '';
        }
    });

    // Inisialisasi Quill editor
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
    placeholder: 'Tulis konten blog di sini...',
});

// Set konten lama jika ada (untuk edit)
var oldContent = document.getElementById('content').value;
if (oldContent) {
    quill.root.innerHTML = oldContent;
}

// Sync dengan textarea untuk form submission
quill.on('text-change', function() {
    document.getElementById('content').value = quill.root.innerHTML;
});

// Juga sync sebelum form submit untuk memastikan
document.querySelector('form').addEventListener('submit', function() {
    document.getElementById('content').value = quill.root.innerHTML;
});
</script>
@endsection
