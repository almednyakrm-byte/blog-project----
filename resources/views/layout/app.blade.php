<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Blog')</title>
    <link href="{{ url('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('assets/css/all.min.css') }}">
</head>

<body>
    @include('layout.nav')
    <!-- Home Section -->


    @yield('content')

    <footer class="footer mt-auto py-3 bg-dark text-light text-center">
        <div class="container">
            <span class="text-muted">&copy; 2024 Your Company. All rights reserved.</span>
        </div>
    </footer>
    <script src="{{ url('assets/js/bootstrap.bundle.js') }}"></script>
</body>

</html>
