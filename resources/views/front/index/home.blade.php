@extends('layouts.front')
@section('content')

    @include('front.index.banner')
    @include('front.index.counter')
    @include('front.index.courses-by-category')
    @include('front.index.trending-courses')
    @include('front.index.reviews')

@endsection
