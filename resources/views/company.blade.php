@include('layouts.navbar.guest') <!-- Include your navbar Blade file -->

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>
    <div class="py-12">
        <div class="container">
            <h2 class="text-center mb-4">{{ $page->title }}</h2> <!-- Display the title -->
            <div class="content text-black">
                {!! $page->content !!} <!-- Display the content stored in the Page table -->
            </div>
        </div>
    </div>

    @include('layouts.footer') <!-- Include your footer Blade file -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>