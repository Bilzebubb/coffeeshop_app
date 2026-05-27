<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Cafein Holic - Modern Coffee Shop Experience">
    <title>Cafein Holic - @yield('title', 'Premium Coffee Shop')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    @yield('head')
    </head>
    <body class="d-flex flex-column min-vh-100"> @include('components.navbar')
        @include('components.toast')
        @include('components.modal')

        <main class="flex-grow-1"> @yield('content')
        </main>

        @include('components.footer')
        @include('components.loading')

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{ asset('js/custom.js') }}"></script>
        @yield('scripts')
    </body>
</html>