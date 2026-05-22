@extends('layouts.app')
 
 @section('meta_title', $setting->products_tittle)

@section('meta_description', $setting->products_discription)
@section('content')



<!-- HERO -->

<section class="hero-bg h-[70vh] flex items-center pt-28">

  <div class="max-w-7xl mx-auto px-6 w-full">

    <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-6">
      Our Products
    </p>

    <h1 class="text-6xl md:text-8xl font-extrabold leading-tight mb-6">

      ENGINEERED <span class="text-orange-500">PRODUCTS</span>

    </h1>

    <p class="text-xl text-gray-300 max-w-3xl leading-9">

      Export-quality fabricated steel and aluminum products designed for strength, durability and industrial performance.

    </p>

  </div>

</section>

<!-- PRODUCTS -->

<section class="py-28 bg-black">

  <div class="max-w-7xl mx-auto px-6 space-y-24">

    @foreach($products as $product)

    <div class="grid lg:grid-cols-2 gap-16 items-center">

        {{-- IMAGE SIDE --}}
        <div class="{{ $loop->iteration % 2 == 0 ? 'order-2 lg:order-2' : '' }}">

            <a href="{{ route('product.details', $product->slug) }}">

                <img
                    src="{{ asset($product->image) }}"
                    class="rounded-3xl h-[500px] w-full object-cover">

            </a>

        </div>

        {{-- CONTENT SIDE --}}
        <div class="{{ $loop->iteration % 2 == 0 ? 'order-1 lg:order-1' : '' }}">

            <p class="uppercase tracking-[3px] text-orange-400 text-sm mb-4">
                {{ $product->category }}
            </p>

            <h2 class="text-5xl font-extrabold mb-8">
                {{ $product->title }}
            </h2>

           

            <div class="space-y-4 text-lg text-gray-300">
                {!! $product->short_discription !!}
            </div>

        </div>

    </div>

    @endforeach

  </div>

</section>


<!-- CTA -->

<section class="py-24 bg-zinc-950 border-y border-white/10">

  <div class="max-w-5xl mx-auto px-6 text-center">

    <h2 class="text-5xl font-extrabold mb-6">

      Need Custom Fabrication Solutions?

    </h2>

    <p class="text-gray-400 text-lg leading-8 mb-10">

      Contact our engineering team for OEM manufacturing, export fabrication and custom-built industrial products.

    </p>

    <a href="{{ route('contact') }}"
    class="bg-orange-500 hover:bg-orange-600 transition px-10 py-4 rounded-lg font-semibold inline-block">

      Contact Us

    </a>

  </div>

</section>
  
  @endsection