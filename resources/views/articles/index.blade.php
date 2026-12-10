<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Articles') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="container">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-4">
                    <a href="{{ route('articles.create') }}" class="btn btn-primary">Create New Article</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Main Picture</th>
                                <th>Title</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($articles as $article)
                                <tr>
                                    <td>{{ $article->created_at->format('Y-m-d') }}</td> <!-- Format the date -->
                                    <td>
                                        @if($article->main_picture)
                                            <img src="{{ asset($article->main_picture) }}" alt="{{ $article->title }}" style="width: 100px; height: auto;">
                                        @else
                                            <img src="{{ asset('assets/images/default_image.jpg') }}" alt="Default Image" style="width: 100px; height: auto;"> <!-- Fallback image -->
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('articles.edit', $article) }}" class="text-decoration-none">{{ $article->title }}</a>
                                    </td>
                                    <td>
                                        <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning btn-sm">Edit</a> <!-- Edit button -->
                                        <form action="{{ route('articles.destroy', $article) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>