<nav class="navbar navbar-expand-lg bg-white sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset($preferences->site_logo ?? 'assets/images/logo60.png') }}" alt="GCSCA">
        </a>
        <title>{{ $preferences->site_title ?? config('app.name', 'Laravel') }}</title>
        <!-- Favicon -->
    <link rel="icon" href="{{ asset($preferences->favicon ?? 'assets/images/icon.jpg') }}" type="image/jpg">

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="aboutDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        About
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="aboutDropdown">
                        <li>
                            <a class="dropdown-item" href="{{ route('company') }}">Company</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('team') }}">Team Members</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('privacy-policy') }}">Privacy Policy</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('terms-and-conditions') }}">Terms & Conditions</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('services') }}">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/#portfolio') }}">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/landing') }}">Contact</a>
                </li>
            </ul>
        </div>
        <div class="dropdown ms-lg-3">
            <button class="btn btn-brand dropdown-toggle" type="button" id="memberPortalDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                Member Portal
            </button>
            <ul class="dropdown-menu" aria-labelledby="memberPortalDropdown">
                <li>
                    <a class="dropdown-item" href="{{ route('login') }}">Login</a>
                </li>
                <li>
                    <a class="dropdown-item" href="https://crm.mp1digital.com/login">Invoice</a>
                </li>
            </ul>
        </div>
    </div>
</nav>