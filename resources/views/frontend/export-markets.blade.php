

@extends('layouts.app')
 @section('meta_title', $setting->export_markets_tittle)

@section('meta_description', $setting->export_markets_discription)
@section('content')
<!-- HERO -->



<section class="hero-bg h-[70vh] flex items-center pt-28">

  <div class="max-w-7xl mx-auto px-6">

    <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-5">
      Export Markets
    </p>

    <h1 class="text-6xl md:text-8xl font-extrabold leading-tight mb-6">

      GLOBAL <span class="text-orange-500">SUPPLY</span>

    </h1>

    <p class="text-xl text-gray-300 max-w-3xl leading-9">

      Delivering export-quality fabricated steel and aluminum products for international OEM and industrial markets.

    </p>

  </div>

</section>

<!-- EXPORT MARKETS -->

<section class="py-28 bg-black">

  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-20">

      <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-4">
        Global Presence
      </p>

      <h2 class="text-5xl font-extrabold">

        International Export Markets

      </h2>

    </div>

    <div class="grid md:grid-cols-3 gap-8">

      <!-- AUSTRALIA -->

      <div class="market-card bg-zinc-950 p-10 rounded-3xl border border-white/10 text-center">

        <div class="text-7xl mb-6">
          🇦🇺
        </div>

        <h3 class="text-3xl font-bold mb-5">
          Australia
        </h3>

        <p class="text-gray-400 leading-8">

          Supplying trailer structures, bull bars and fabricated assemblies for transport and industrial applications.

        </p>

      </div>

      <!-- NEW ZEALAND -->

      <div class="market-card bg-zinc-950 p-10 rounded-3xl border border-white/10 text-center">

        <div class="text-7xl mb-6">
          🇳🇿
        </div>

        <h3 class="text-3xl font-bold mb-5">
          New Zealand
        </h3>

        <p class="text-gray-400 leading-8">

          Delivering export-grade steel and aluminum fabricated products for OEM and logistics industries.

        </p>

      </div>

      <!-- GLOBAL OEM -->

      <div class="market-card bg-zinc-950 p-10 rounded-3xl border border-white/10 text-center">

        <div class="text-7xl mb-6">
          🌍
        </div>

        <h3 class="text-3xl font-bold mb-5">
          Global OEM Markets
        </h3>

        <p class="text-gray-400 leading-8">

          Supporting international engineering businesses with precision fabrication and manufacturing solutions.

        </p>

      </div>

    </div>

  </div>

</section>

<!-- EXPORT STRENGTH -->

<section class="py-28 bg-zinc-950">

  <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">

    <div>

      <img
      src="https://images.unsplash.com/photo-1509391366360-2e959784a276?q=80&w=1400&auto=format&fit=crop"
      class="rounded-3xl h-[600px] w-full object-cover">

    </div>

    <div>

      <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-5">
        Export Strength
      </p>

      <h2 class="text-5xl font-extrabold mb-8">

        Built For International Standards

      </h2>

      <p class="text-gray-400 leading-8 mb-8">

        Our manufacturing systems are optimized for export packaging, container loading efficiency and overseas assembly operations.

      </p>

      <div class="space-y-5 text-lg text-gray-300">

        <div>✔ Export-ready fabrication systems</div>

        <div>✔ Container-optimized production</div>

        <div>✔ Strong welding standards</div>

        <div>✔ Dimensional accuracy</div>

        <div>✔ Reliable production timelines</div>

        <div>✔ OEM manufacturing support</div>

      </div>

    </div>

  </div>

</section>
@endsection