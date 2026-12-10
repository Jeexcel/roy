<!doctype html>
<html lang="en">
@include('layouts.navbar.guest') <!-- Include your navbar Blade file -->

<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
        .team-member img {
            width: 402px;  /* Set the width to 402px */
            height: 480px; /* Set the height to 480px */
            object-fit: cover; /* Ensures the image covers the area without distortion */
        }
    </style>
</head>

<body>
    <!-- TEAM -->
    <section id="team" class="section-padding mt-5 mb-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center" data-aos="fade-down">
                    <div class="section-title">
                        <h1 class="display-4 fw-semibold text-white">TEAM MEMBERS</h1>
                        <div class="line"></div>
                    </div>
                </div>
            </div>
            <div class="row g-4 text-center">
                @foreach($teamMembers as $member)
                    <div class="col-md-3" data-aos="fade-up" data-aos-delay="350">
                        <div class="team-member image-zoom">
                            <div class="image-zoom-wrapper">
                                <img src="{{ asset($member->picture) }}" alt="{{ $member->name }}" loading="lazy" width="300" height="300">
                            </div>
                            <div class="team-member-content">
                                <h5 class="text-white">{{ $member->name }}</h5>
                                <p class="mb-o text-white">{{ $member->title }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script> 
    <script src="{{ asset('assets/js/main.js') }}"></script>
    @include('layouts.footer') <!-- Include your footer Blade file -->
</body>
</html>