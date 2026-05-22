@extends('layouts.app')

@section('meta_title', $product->meta_title ?? $product->title)

@section('meta_description', $product->meta_description ?? $product->short_discription)

@section('content')

<!-- HERO -->

<section class="hero-bg h-[60vh] flex items-center pt-28">

    <div class="max-w-7xl mx-auto px-6">

        <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-5">
            Product Details
        </p>

        <h1 class="text-5xl md:text-7xl font-extrabold leading-tight">

            {{ $product->title }}

        </h1>

    </div>

</section>

<!-- PRODUCT DETAILS -->

<section class="py-28 bg-black">

    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">

        <!-- IMAGE -->

        <div>

            <img
                src="{{ asset($product->image) }}"
                class="rounded-3xl w-full h-[600px] object-cover">

        </div>

        <!-- CONTENT -->

        <div>

            <p class="uppercase tracking-[3px] text-orange-400 text-sm mb-4">

                {{ $product->category }}

            </p>

            <h2 class="text-5xl font-extrabold mb-8">

                {{ $product->title }}

            </h2>

            <div class="text-gray-300 leading-8 space-y-6 text-lg">

                {!! $product->short_discription !!}

            </div>

            <div class="mt-10">

                <a href="{{ route('contact') }}"
                   class="bg-orange-500 hover:bg-orange-600 transition px-10 py-4 rounded-lg font-semibold inline-block">

                    Contact Us

                </a>

            </div>

        </div>

    </div>

</section>

@endsection