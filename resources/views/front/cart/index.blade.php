@extends('layouts.front')
@section('content')

    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- =======================
        Page Banner START -->
        @include('front.cart.title')
        <!-- =======================
        Page Banner END -->

        <!-- =======================
        Page content START -->
        <section class="pt-5">
            <div class="container">

                @if($cartItems->isNotEmpty())
                    <div class="row g-4 g-sm-5">
                        <!-- Main content START -->
                        @include('front.cart.cart')
                        <!-- Main content END -->

                        <!-- Right sidebar START -->
                        @include('front.cart.invoice')
                        <!-- Right sidebar END -->
                    </div><!-- Row END -->
                @else
                    @include('front.cart.empty')
                @endif

            </div>
        </section>
        <!-- =======================
        Page content END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->

@endsection
