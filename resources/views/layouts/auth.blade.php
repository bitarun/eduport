<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <title>Eduport - قالب HTML دوره آنلاین و آموزش</title>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="Eduport - قالب HTML دوره آنلاین و آموزش">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ Vite::asset('resources/assets/images/favicon.ico') }}">

    @vite('resources/css/app.css')

</head>

<body>

@if(session()->has('toast'))
    @include('partials.shared.toast')
@endif

<!-- **************** MAIN CONTENT START **************** -->
<main>
    @yield('content')
</main>
<!-- **************** MAIN CONTENT END **************** -->

<div id="toastContainer" class="position-fixed left-2 bottom-3"></div>

<!-- Back to top -->
<div class="back-top"><i class="bi bi-arrow-up-short position-absolute top-50 start-50 translate-middle"></i></div>

@vite('resources/js/app.js')
</body>

</html>
