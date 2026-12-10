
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
    
    @include('layouts.navbar.guest')<!-- Include your navbar Blade file -->
</head>
    <body data-bs-spy="scroll" data-bs-target=".navbar">

<section class="section-padding bg-light" id="all-blogs">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center" data-aos="fade-down" data-aos-delay="150">
                <div class="section-title">
                    <h2 class="display-4 fw-semibold">All Blogs</h2>
                    <div class="line"></div>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach($articles as $article) <!-- Loop through all articles -->
                <div class="col-md-4" data-aos="fade-right" data-aos-delay="350">
                    <div class="blog-post image-zoom">
                        <div class="image-zoom-wrapper">
                            @if($article->main_picture) <!-- Check if there's a main picture -->
                                <img src="{{ asset($article->main_picture) }}" alt="{{ $article->title }}" class="img-fluid">
                            @else
                                <img src="{{ asset('assets/images/default_image.jpg') }}" alt="Default Image" class="img-fluid"> <!-- Fallback image -->
                            @endif
                        </div>
                        <h5 class="mt-4">{{ $article->title }}</h5>
                        <p>{{ Str::limit(strip_tags($article->content), 100) }}</p> <!-- Limit the content to 100 characters -->
                        <a href="{{ route('articles.showblog', $article->slug) }}">Read More</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@include('layouts.footer') <!-- Include your footer Blade file -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<script src="https://unpkg.com/aos@next/dist/aos.js"></script> 
<script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>