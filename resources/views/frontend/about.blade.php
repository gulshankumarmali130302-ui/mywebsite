@extends('layouts.app')
 
@section('meta_title', $setting->aboutus_tittle)

@section('meta_description', $setting->aboutus_discription)
@section('content')


 <!-- HERO -->

<section class="hero-bg h-[70vh] flex items-center pt-28">

  <div class="max-w-7xl mx-auto px-6 w-full">

    <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-6">
      HOME / ABOUT US
    </p>

    <h1 class="text-6xl md:text-8xl font-extrabold mb-5">
      ABOUT <span class="text-orange-500">US</span>
    </h1>

    <p class="text-2xl text-gray-300">
      Building Stronger. Delivering Better.
    </p>

  </div>

</section>

<!-- ABOUT SECTION -->

<section class="bg-white text-black py-24">

  <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16">

    <!-- LEFT -->

    <div>

      <p class="text-xl leading-10 mb-10 text-gray-700">

        At Metal Range Engineering Pvt Ltd, we combine modern fabrication technology with skilled workmanship to deliver high-quality steel and aluminum products for international markets.

      </p>

      <h2 class="text-4xl font-extrabold mb-4">
        Our company is built on:
      </h2>

      <div class="w-20 h-1 bg-orange-500 mb-10"></div>

      <div class="space-y-5 text-lg text-gray-700">

        <div>✔ Precision engineering</div>

        <div>✔ Export-focused manufacturing</div>

        <div>✔ Strong welding standards</div>

        <div>✔ Dimensional accuracy</div>

        <div>✔ Reliable delivery</div>

        <div>✔ Long-term customer partnerships</div>

      </div>

      <h2 class="text-4xl font-extrabold mt-16 mb-4">
        We specialize in manufacturing:
      </h2>

      <div class="w-20 h-1 bg-orange-500 mb-10"></div>

      <div class="space-y-5 text-lg text-gray-700">

        <div>✔ Bare trailer chassis</div>

        <div>✔ Car carrier structures</div>

        <div>✔ Tip trailer components</div>

        <div>✔ Bull bars</div>

        <div>✔ Aluminum fabricated products</div>

        <div>✔ SKD trailer assemblies</div>

        <div>✔ Heavy-duty steel structures</div>

        <div>✔ Custom fabrication solutions</div>

      </div>

      <p class="text-xl leading-10 mt-12 text-gray-700">

        Our manufacturing systems are designed to maintain production consistency, structural reliability, and export-grade quality standards.

      </p>

    </div>

    <!-- RIGHT -->

    <div class="space-y-8">

      <img
      src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?q=80&w=1400&auto=format&fit=crop"
      class="rounded-3xl h-[280px] w-full object-cover">

      <img
      src="https://images.unsplash.com/photo-1513828583688-c52646db42da?q=80&w=1400&auto=format&fit=crop"
      class="rounded-3xl h-[280px] w-full object-cover">

      <img
      src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?q=80&w=1400&auto=format&fit=crop"
      class="rounded-3xl h-[280px] w-full object-cover">

    </div>

  </div>

</section>

<!-- STATS -->

<section class="bg-zinc-950 py-16 border-y border-white/10">

  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-10 text-center">

    <div>
      <h2 class="text-6xl font-extrabold text-orange-500 mb-4">
        10+
      </h2>

      <p class="text-xl text-gray-300">
        Years Experience
      </p>
    </div>

    <div>
      <h2 class="text-6xl font-extrabold text-orange-500 mb-4">
        50+
      </h2>

      <p class="text-xl text-gray-300">
        Skilled Professionals
      </p>
    </div>

    <div>
      <h2 class="text-6xl font-extrabold text-orange-500 mb-4">
        25+
      </h2>

      <p class="text-xl text-gray-300">
        Countries Exported
      </p>
    </div>

    <div>
      <h2 class="text-6xl font-extrabold text-orange-500 mb-4">
        100%
      </h2>

      <p class="text-xl text-gray-300">
        Customer Satisfaction
      </p>
    </div>

  </div>

</section>
@endsection
 
