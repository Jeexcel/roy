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

        .form-control {
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Add shadow to input boxes */
            transition: transform 0.2s; /* Smooth transition for zoom effect */
        }

        .form-control:hover {
            transform: scale(1.05); /* Zoom in slightly on hover */
        }

        .btn {
            transition: transform 0.2s; /* Smooth transition for zoom effect */
        }

        .btn:hover {
            transform: scale(1.05); /* Zoom in slightly on hover */
        }

        .card {
            margin: 20px; /* Add some margin around the card */
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header text-center">
                        <h4>Contact Us</h4>
                    </div>
                      @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif


                    <div class="card-body">
                        <form action="{{ route('send_email') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Email" required>
                            </div>
                            <div class="mb-3">
                                <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                            </div>
                            <div class="mb-3">
                                <textarea name="message" class="form-control" placeholder="Message" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    @include('layouts.footer') <!-- Include your footer Blade file -->
</body>
</html>