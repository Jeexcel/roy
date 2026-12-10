<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $preferences->site_title ?? config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Favicon -->
    <link rel="icon" href="{{ asset($preferences->favicon ?? 'assets/images/icon.jpg') }}" type="image/jpg">

        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

        <!-- Add this in the <head> section of your layout file -->
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">


        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.css" integrity="sha512-In/+MILhf6UMDJU4ZhDL0R0fEpsp4D3Le23m6+ujDWXwl3whwpucJG1PEmI3B07nyJx+875ccs+yX2CqQJUxUw==" crossorigin="anonymous" referrerpolicy="no-referrer" />


        <style>
            /* Adjust the size of the Dropify input */
            .dropify-wrapper {
                max-width: 150px; /* Set your desired width */
                max-height: 100px; /* Set your desired height */
            }
        
            /* Adjust the size of the Dropify preview */
            .dropify-preview {
                width: 100%; /* Make sure it takes the full width */
                height: auto; /* Adjust height as needed */
            }
        
       

            /* Increase specificity for Dropify messages */
.dropify-wrapper .dropify-message {
    font-size: 8px !important; /* Adjust font size */
}

.dropify-wrapper .dropify-filename {
    font-size: 8px !important; /* Adjust font size */
}

.dropify-wrapper .dropify-clear {
    font-size: 8px !important; /* Adjust font size */
}


html, body {
    height: 100%;
    margin: 0;
}

#page-container {
    position: relative;
    min-height: 100vh;
}

#content-wrap {
    padding-bottom: 2.5rem; /* Space for the footer */
}

#footer {
    position: absolute;
    bottom: 0;
    width: 100%;
    height: 2.5rem; /* Footer height */
    background-color: #333; /* Example background color */
    color: white; /* Text color */
    text-align: center;
    line-height: 2.5rem; /* Center text vertically */
}


        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('scripts')
        

       

        <!-- Jquery First -->
        <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-GVKGN7DYWW"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js" integrity="sha512-8QFTrG0oeOiyWo/VM9Y8kgxdlCryqhIxVeRpWSezdRRAvarxVtwLnGroJgnVW9/XBRduxO/z1GblzPrMQoeuew==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-GVKGN7DYWW');
</script>

        <!-- Alpine Store Initialization -->
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.store('sidebar', {
                    open: true
                })
            })
        </script>
     <script>
        $(document).ready(function() {
            $('.dropify').dropify({
                messages: {
                    default: 'Drag and drop a file here or click',
                    replace: 'Drag and drop or click to replace',
                    remove:  'Remove',
                    error:   'Oops, something wrong appended.'
                },
                limitSize: '24M', // Limit file size to 2MB
                allowedFileExtensions: ['jpg', 'png', 'pdf', 'ico'] // Allowed file types
            });
        });
    </script>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            @include('layouts.navigation')
            
            <div class="flex">
                <!-- Sidebar -->
                @auth
                    <x-sidebar />
                @endauth

                <main class="main-content flex-1 p-6 transition-all duration-300" :class="{ 'ml-64': $store.sidebar.open }">
                    @auth
                        @include('layouts.navbar.auth') <!-- Navbar for logged-in users -->
                    @else
                        @include('layouts.navbar.guest') <!-- Navbar for guests -->
                    @endauth

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

                    <!-- Page Content -->
                    {{ $slot }}
                </main>
            </div>
         
            

            
            @auth
                @include('layouts.navbar.auth') <!-- Navbar for logged-in users -->
            @else
                @include('layouts.footer') <!-- Navbar for guests -->
            @endauth
        </div>
    </body>
    
    <footer class="bg-gray-800 text-white py-4">
        <div class="max-w-7xl mx-auto text-center">
            <p class="text-sm">
                Designed By <a href="https://jopatech.com" class="underline hover:text-gray-400">Jopatech</a>
            </p>
        </div>
    </footer>
</html>
