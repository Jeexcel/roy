@include('layouts.navbar.guest') <!-- Include your navbar Blade file -->

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
</head>

<body>
    <div class="py-12">
        <div class="container">
            <div class="row">
                <div class="col-md-9"> <!-- Main article content -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="article-content">
                            <div style="width: 300px; overflow: hidden; margin-top: 20px;"> <!-- Added margin-top for spacing -->
                                @if($article->main_picture)
                                    <img src="{{ asset($article->main_picture) }}" alt="Main Picture" class="img-fluid" style="width: 100%; height: auto;"> <!-- Make the image responsive -->
                                @endif
                            </div>
                            <div style="color: black;">
                                {!! $article->content !!} 
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3"> <!-- Previous blogs section -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
                        <h4>Previous Blogs</h4>
                        <ul class="list-group">
                            @foreach($previousBlogs as $prevArticle)
                                <li class="list-group-item">
                                    <a href="{{ route('articles.showblog', $prevArticle->slug) }}" class="text-decoration-none">{{ $prevArticle->title }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footer') <!-- Include your footer Blade file -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script> 
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>