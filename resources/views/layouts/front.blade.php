<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <title>Eduport - قالب HTML دوره آنلاین و آموزش</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="description" content="Eduport - قالب HTML دوره آنلاین و آموزش">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Fonts -->
    {{--<link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet"/>--}}

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ Vite::asset('resources/assets/images/favicon.ico') }}">

    <script src="https://lib.arvancloud.ir/jquery/3.6.3/jquery.js" crossorigin="anonymous"
            referrerpolicy="no-referrer"></script>

    <!-- Scripts -->
    @vite('resources/css/app.css')
</head>

<body>

@if(session()->has('toast'))
    @include('partials.shared.toast')
@endif
@include('partials.front.header')

<!-- **************** MAIN CONTENT START **************** -->
<main>
    @yield('content')
</main>
<!-- **************** MAIN CONTENT END **************** -->

@include('partials.front.footer')

<div id="toastContainer" class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999;"></div>

@vite('resources/js/app.js')

</body>
</html>
