<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create Article') }}
        </h2>
    </x-slot>

    <x-head.tinymce-config/>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize TinyMCE
            tinymce.init({
                selector: 'textarea#myeditorinstance',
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

                <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                    @csrf
                    <div class="mb-4">
                        <label for="main_picture" class="form-label">Main Picture</label>
                        <input type="file" name="main_picture" id="main_picture" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-4">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" name="title" id="title" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label for="content" class="form-label">Content</label>
                        <textarea name="content" id="myeditorinstance" class="form-control"></textarea>
                        <textarea name="content" id="content" style="display:none;"></textarea> <!-- Hidden textarea for validation -->
                    </div>
                 
                    <button type="submit" class="btn btn-primary">Create Article</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>