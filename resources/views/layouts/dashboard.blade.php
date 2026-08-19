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

    <script src="https://lib.arvancloud.ir/jquery/3.6.3/jquery.js" crossorigin="anonymous"
            referrerpolicy="no-referrer"></script>

    @vite('resources/css/app.css')

</head>

<body>

@include('partials.dashboard.header')

@if(session()->has('toast'))
    @include('partials.shared.toast')
@endif

<!-- **************** MAIN CONTENT START **************** -->
<main>

    @include('partials.dashboard.banner')

    <!-- =======================
    Page content START -->
    <section class="pt-0">
        <div class="container">
            <div class="row">

                @include('partials.dashboard.sidebar')

                @yield('content')

            </div>
        </div>
    </section>
    <!-- =======================
    Page content END -->

</main>
<!-- **************** MAIN CONTENT END **************** -->

@include('partials.dashboard.footer')

<div id="toastContainer" class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999;"></div>
<!-- Back to top -->
<div class="back-top"><i class="bi bi-arrow-up-short position-absolute top-50 start-50 translate-middle"></i></div>

@vite('resources/js/app.js')

</body>

</html>
