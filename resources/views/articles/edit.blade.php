<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Article') }}
        </h2>
    </x-slot>

    <x-head.tinymce-config/>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize TinyMCE
            tinymce.init({
                selector: 'textarea#myeditorinstance', // Match this with your textarea ID
                plugins: 'code table lists',
                toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright | indent outdent | bullist numlist | code | table',
                setup: function(editor) {
                    editor.on('change', function() {
                        editor.save(); // Update the hidden textarea with the content
                    });
                }
            });
        });

        function validateForm() {
            // Get the content from TinyMCE
            const content = tinymce.get('myeditorinstance').getContent();
            // Set the content to the hidden textarea
            document.getElementById('content').value = content;

            // Check if the content is empty
            if (!content.trim()) {
                alert('Content cannot be empty.');
                return false; // Prevent form submission
            }

            return true; // Allow form submission
        }
    </script>

    <div class="py-12">
        <div class="container">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if (session('success'))
                    <div class="mb-4 alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $article->title) }}" required>
                    </div>
                    <div class="mb-4">
                        <label for="content" class="form-label">Content</label>
                        <textarea name="content" id="myeditorinstance" class="form-control" required>{{ old('content', $article->content) }}</textarea>
                        <textarea name="content" id="content" style="display:none;"></textarea> <!-- Hidden textarea for validation -->
                    </div>
                    <div class="mb-4">
                        <label for="slug" class="form-label">Slug</label>
                        <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $article->slug) }}" required>
                    </div>
                    <div class="mb-4">
                        <label for="main_picture" class="form-label">Main Picture</label>
                        <input type="file" name="main_picture" id="main_picture" class="form-control" accept="image/*">
                    </div>
                    <button type="submit" class="btn btn-primary">Update Article</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>