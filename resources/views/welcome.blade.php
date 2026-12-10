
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
    
    
    <style>
        .carousel-container {
            width: 100%;
            overflow: hidden; /* Hide overflow */
            position: relative;
        }

        .carousel {
            display: flex;
            transition: transform 0.5s ease; /* Smooth transition */
        }

        .carousel img {
            width: 33.33%; /* Show 3 images at a time */
            height: auto; /* Maintain aspect ratio */
            user-drag: none; /* Prevent image dragging */
            pointer-events: none; /* Prevent pointer events on images */
        }

        .carousel img {
            pointer-events: auto; /* Allow pointer events on images */
        }
    </style>
</head>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-GVKGN7DYWW"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-GVKGN7DYWW');
</script>

<body data-bs-spy="scroll" data-bs-target=".navbar">

    <!-- NAVBAR -->
    @include('layouts.navbar.guest')<!-- Include your navbar Blade file -->

    <!-- Hero Section -->
    <section id="hero" class="min-vh-100 d-flex align-items-center text-center">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 data-aos="fade-left" class="text-uppercase text-white fw-semibold display-1">Welcome</h2>
                    <h5 class="text-white mt-3 mb-4" data-aos="fade-right">Welcome To the Daud Susu Website</h5>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center" data-aos="fade-down" data-aos-delay="50">
                    <div class="section-title">
                        <h2 class="display-4 fw-semibold">Our CEO</h2>
                        <div class="line"></div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-between align-items-center custom-spacing">
                <div class="col-lg-7" data-aos="fade-right" data-aos-delay="200">
                    <img src="{{ asset($preferences->ceo_picture ?? 'assets/images/Picture3.jpg') }}" alt="CEO" style="width: 60%; height: auto;" loading="lazy" width="600" height="400">                </div>
                <div data-aos="fade-left" data-aos-delay="250" class="col-lg-5">
                    <h3>Daud YahYah</h3>
                    <p class="mt-3 mb-4 text-black">C.E.O</p>
                    <div class="d-flex pt-4 mb-3">
                        <div>
                            <h5>About DAUD Bank</h5>
                            <p class="mt-3 mb-4 text-black"> Daud Bank is a local financial institution in Ghana dedicated to providing reliable banking services to individuals, businesses, and communities. Known for its customer-centric approach, Daud Bank offers a range of financial products, including savings and current accounts, loans, and digital banking solutions. With a commitment to innovation and financial inclusion, the bank aims to support economic growth and empower small and medium-sized enterprises (SMEs) across Ghana. Its focus on trust, security, and personalized service has made it a preferred choice for many local customers.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TEAM -->
    <section id="team" class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center" data-aos="fade-down" data-aos-delay="150">
                    <div class="section-title">
                        <h2 class="display-4 fw-semibold">TEAM MEMBERS</h2>
                        <div class="line"></div>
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
                <div class="text-center mt-4">
                    <a href="{{ url('/team') }}" class="btn btn-floating">See More</a>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section id="services" class="section-padding border-top">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center" data-aos="fade-down" data-aos-delay="150">
                    <div class="section-title">
                        <h2 class="display-4 fw-semibold">Our Services</h2>
                        <div class="line"></div>
                    </div>
                </div>
            </div>
            <div class="row g-4 text-center">
                <div class="col-lg-4 col-sm-6" data-aos="fade-up" data-aos-delay="150">
                    <div class="service theme-shadow p-lg-5 p-4">
                        <div class="iconbox">
                            <i class="ri-bank-card-fill"></i>
                        </div>
                        <h5 class="mt-4 mb-3">Savings & Current Accounts</h5>
                        <p>Open savings accounts to earn interest or current accounts for daily transactions with debit card access.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6" data-aos="fade-down" data-aos-delay="350">
                    <div class="service theme-shadow p-lg-5 p-4">
                        <div class="iconbox">
                            <i class="ri-money-dollar-circle-fill"></i>
                        </div>
                        <h5 class="mt-4 mb-3">Loans & Credit Facilities</h5>
                        <p>Access personal, business, and SME loans with flexible repayment options to achieve your financial goals.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6" data-aos="fade-left" data-aos-delay="550">
                    <div class="service theme-shadow p-lg-5 p-4">
                        <div class="iconbox">
                            <i class="ri-smartphone-fill"></i>
                        </div>
                        <h5 class="mt-4 mb-3">Mobile & Online Banking</h5>
                        <p>Manage your finances conveniently with our secure mobile app and internet banking platform.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6" data-aos="fade-right" data-aos-delay="750">
                    <div class="service theme-shadow p-lg-5 p-4">
                        <div class="iconbox">
                            <i class="ri-line-chart-fill"></i>
                        </div>
                        <h5 class="mt-4 mb-3">Fixed Deposits & Investment Services</h5>
                        <p>Grow your savings with our fixed deposit accounts and investment plans offering competitive interest rates.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6" data-aos="fade-down" data-aos-delay="950">
                    <div class="service theme-shadow p-lg-5 p-4">
                        <div class="iconbox">
                            <i class="ri-exchange-dollar-fill"></i>
                        </div>
                        <h5 class="mt-4 mb-3">International Money Transfers</h5>
                        <p>Send and receive funds securely through our global remittance partners and banking network.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6" data-aos="fade-up" data-aos-delay="1150">
                    <div class="service theme-shadow p-lg-5 p-4">
                        <div class="iconbox">
                            <i class="ri-atm-fill"></i>
                        </div>
                        <h5 class="mt-4 mb-3">ATM & Card Services</h5>
                        <p>Enjoy seamless transactions with our debit and credit card services at ATMs and POS terminals nationwide.</p>
                    </div>
                </div>
            </div>
            
    </section>

    <!-- Counter -->
    <section id="counter" class="section-padding">
        <div class="container text-center">
            <div class="row g-4">
                <div class="col-lg-3 col-sm-6" data-aos="fade-up" data-aos-delay="150">
                    <h2 class="text-white display-4 counter1">0+</h2>
                    <h6 class="text-uppercase mb-0 text-white mt-3">Total Users</h6>
                </div>
                <div class="col-lg-3 col-sm-6" data-aos="fade-down" data-aos-delay="350">
                    <h2 class="text-white display-4 counter2">0+</h2>
                    <h6 class="text-uppercase mb-0 text-white mt-3">Reports Submitted</h6>
                </div>
                <div class="col-lg-3 col-sm-6" data-aos="fade-right" data-aos-delay="550">
                    <h2 class="text-white display-4 counter3">0+</h2>
                    <h6 class="text-uppercase mb-0 text-white mt-3">Dues Paid</h6>
                </div>
                <div class="col-lg-3 col-sm-6" data-aos="fade-left" data-aos-delay="750">
                    <h2 class="text-white display-4 counter4">0+</h2>
                    <h6 class="text-uppercase mb-0 text-white mt-3">Total Users</h6>
                </div>
            </div>
        </div>
    </section>

    <!-- PORTFOLIO -->
    <section id="portfolio" class="section-padding">  
        <div class="container">
            <div class="row">
                <div class="col-12 text-center" data-aos="fade-down" data-aos-delay="150">
                    <div class="section-title">
                        <h2 class="display-4 fw-semibold">OUR Gallery</h2>
                        <div class="line"></div>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                @foreach($galleryImages as $image)
                    <div class="col-md-4" data-aos="fade-down" data-aos-delay="350">
                        <div class="portfolio-item image-zoom">
                            <div class="image-zoom-wrapper">
                                <img src="{{ asset($image->image_path) }}" alt="{{ $image->caption }}" loading="lazy" width="400" height="300">
                            </div>
                            <a href="{{ asset($image->image_path) }}" data-fancybox="gallery" class="iconbox"><i class="ri-search-2-line"></i></a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <div class="section-divider"></div> <!-- Top Divider -->

    <div class="swiper-container" style="width: 100%; height: 50%;">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <img src="{{ asset('assets/images/mp1digital.jpg') }}" alt="Image 1">
            </div>
            <div class="swiper-slide">
                <img src="{{ asset('assets/images/Ghamfin-Logo.png') }}" alt="Image 2">
            </div>
            <div class="swiper-slide">
                <img src="{{ asset('assets/images/GIZ.png') }}" alt="Image 3">
            </div>
            <div class="swiper-slide">
                <img src="{{ asset('assets/images/Bank-of-Ghan-Logo.png') }}" alt="Image 4">
            </div>
            <div class="swiper-slide">
                <img src="{{ asset('assets/images/Ministry-of-Finance-Ghana.png') }}" alt="Image 6">
            </div>
        </div>
    </div>

    <div class="section-divider"></div> <!-- Bottom Divider -->



    <!-- BLOG -->
    <section class="section-padding bg-light" id="blog">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center" data-aos="fade-down" data-aos-delay="150">
                    <div class="section-title">
                        <h2 class="display-4 fw-semibold">Recent News & Articles</h2>
                        <div class="line"></div>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach($articles->take(4) as $article) <!-- Take the first 4 articles -->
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
            <div class="text-center mt-4">
                <a href="{{ route('articles.allBlogs') }}" class="btn btn-floating">See More</a> <!-- Updated link to the all blogs page -->
            </div>
        </div>
    </section>

    @include('layouts.footer') <!-- Include your footer Blade file -->


<script>
    const images = [
        'url(/assets/images/image1.jpg)',
        'url(/assets/images/image2.jpg)',
        'url(/assets/images/image3.jpg)',
    ];

    let currentIndex = 0;

    function changeBackground() {
        const hero = document.getElementById('hero');
        
        // Fade out
        hero.style.opacity = 0;

        setTimeout(() => {
            // Change the background image after the fade-out transition
            hero.style.backgroundImage = images[currentIndex];
            currentIndex = (currentIndex + 1) % images.length; // Loop back to the first image
            
            // Fade in
            hero.style.opacity = 1;
        }, 1000); // Match this duration with the CSS transition duration
    }

    // Change background every 5 seconds
    setInterval(changeBackground, 5000);

    // Set the initial background
    changeBackground();
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var swiper = new Swiper('.swiper-container', {
            slidesPerView: 3, // Allows for responsive slides
            spaceBetween: 0, // Adjust this value to reduce space between slides
            centeredSlides: true, // Centers the active slide
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            grabCursor: true, // Changes cursor to a grab hand when hovering over the slider
            loop: true, // Enable looping of slides
            autoplay: {
                delay: 2500, // Delay between transitions (in milliseconds)
                disableOnInteraction: false, // Continue autoplay after user interactions
            },
        });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<script src="https://unpkg.com/aos@next/dist/aos.js"></script> 
<script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>