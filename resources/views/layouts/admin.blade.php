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

    @vite('resources/css/admin.css')

</head>

<body>


<!-- **************** MAIN CONTENT START **************** -->
<main>

    @include('partials.admin.sidebar')

    <!-- Page content START -->
    <div class="page-content">

        @include('partials.admin.navbar')

        <!-- Page main content START -->
        <div class="page-content-wrapper border">

            @include('partials.admin.title')

            @yield('content')

        </div>
        <!-- Page main content END -->

    </div>
    <!-- Page content END -->

</main>
<!-- **************** MAIN CONTENT END **************** -->

<div id="toastContainer" class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999;"></div>

<!-- Back to top -->
<div class="back-top"><i class="bi bi-arrow-up-short position-absolute top-50 start-50 translate-middle"></i></div>

@vite('resources/js/admin.js')

</body>

</html>
