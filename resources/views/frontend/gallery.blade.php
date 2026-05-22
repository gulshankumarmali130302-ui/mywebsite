@extends('layouts.app')

@section('meta_title', $setting->gallery_tittle)

@section('meta_description', $setting->gallery_discription)
@section('content')


<!-- HERO -->

<section class="hero-bg h-[70vh] flex items-center pt-28">

  <div class="max-w-7xl mx-auto px-6">

    <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-5">
      Our Gallery
    </p>

    <h1 class="text-6xl md:text-8xl font-extrabold leading-tight mb-6">

      FACTORY & <span class="text-orange-500">FABRICATION</span>

    </h1>

    <p class="text-xl text-gray-300 max-w-3xl leading-9">

      Explore our manufacturing systems, fabrication facilities, industrial projects and export-quality engineering operations.

    </p>

  </div>

</section>

<!-- GALLERY -->

<section class="py-28 bg-black">

  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-20">

      <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-4">
        Manufacturing Gallery
      </p>

      <h2 class="text-5xl font-extrabold">

        Inside Our Production Facility

      </h2>

    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

      <!-- IMAGE 1 -->
      @foreach($galleries as $gallery)
      <div class="gallery-img">

        <img

        src="{{ asset($gallery->image) }}"
        
        class="h-[450px] w-full object-cover">

      </div>

      @endforeach

    </div>

  </div>

</section>

<!-- CTA -->

<section class="py-24 bg-zinc-950 border-y border-white/10">

  <div class="max-w-5xl mx-auto px-6 text-center">

    <h2 class="text-5xl font-extrabold mb-6">

      Looking For OEM Fabrication Support?

    </h2>

    <p class="text-gray-400 text-lg leading-8 mb-10">

      Contact Metal Range Engineering Pvt Ltd for trailer fabrication, aluminum products and export manufacturing solutions.

    </p>

    <a href="{{ route('contact') }}"
    class="bg-orange-500 hover:bg-orange-600 transition px-10 py-4 rounded-lg font-semibold inline-block">

      Contact Our Team

    </a>

  </div>

</section>
@endsection

 