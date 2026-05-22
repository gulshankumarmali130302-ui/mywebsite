@extends('layouts.app')
@section('meta_title', $setting->manufacturing_process_tittle)

@section('meta_description', $setting->manufacturing_process_discription)
@section('content')

<!-- HERO -->

<section class="hero-bg h-[70vh] flex items-center pt-28">

  <div class="max-w-7xl mx-auto px-6">

    <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-5">
      Manufacturing Process
    </p>

    <h1 class="text-6xl md:text-8xl font-extrabold leading-tight mb-6">

      ENGINEERED <span class="text-orange-500">PRODUCTION</span>

    </h1>

    <p class="text-xl text-gray-300 max-w-3xl leading-9">

      Our fabrication and manufacturing systems are designed to ensure precision, strength, dimensional accuracy and export-grade quality.

    </p>

  </div>

</section>

<!-- PROCESS SECTION -->

<section class="py-28 bg-black">

  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-20">

      <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-4">
        Production Workflow
      </p>

      <h2 class="text-5xl font-extrabold">

        Our Manufacturing Process

      </h2>

    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">

      <!-- STEP 1 -->

      <div class="process-card bg-zinc-950 p-8 rounded-3xl border border-white/10">

        <div class="text-6xl font-extrabold text-orange-500 mb-6">
          01
        </div>

        <h3 class="text-2xl font-bold mb-4">
          Design & Engineering
        </h3>

        <p class="text-gray-400 leading-8">

          Technical drawings, dimensional planning and engineering development according to customer requirements.

        </p>

      </div>

      <!-- STEP 2 -->

      <div class="process-card bg-zinc-950 p-8 rounded-3xl border border-white/10">

        <div class="text-6xl font-extrabold text-orange-500 mb-6">
          02
        </div>

        <h3 class="text-2xl font-bold mb-4">
          Material Preparation
        </h3>

        <p class="text-gray-400 leading-8">

          Raw materials are inspected and prepared for accurate fabrication and manufacturing processes.

        </p>

      </div>

      <!-- STEP 3 -->

      <div class="process-card bg-zinc-950 p-8 rounded-3xl border border-white/10">

        <div class="text-6xl font-extrabold text-orange-500 mb-6">
          03
        </div>

        <h3 class="text-2xl font-bold mb-4">
          CNC / Plasma Cutting
        </h3>

        <p class="text-gray-400 leading-8">

          Precision cutting systems ensure consistent fabrication dimensions and clean structural finishing.

        </p>

      </div>

      <!-- STEP 4 -->

      <div class="process-card bg-zinc-950 p-8 rounded-3xl border border-white/10">

        <div class="text-6xl font-extrabold text-orange-500 mb-6">
          04
        </div>

        <h3 class="text-2xl font-bold mb-4">
          Jig-Based Assembly
        </h3>

        <p class="text-gray-400 leading-8">

          Assembly systems are designed to maintain structural accuracy and production consistency.

        </p>

      </div>

      <!-- STEP 5 -->

      <div class="process-card bg-zinc-950 p-8 rounded-3xl border border-white/10">

        <div class="text-6xl font-extrabold text-orange-500 mb-6">
          05
        </div>

        <h3 class="text-2xl font-bold mb-4">
          MIG / TIG Welding
        </h3>

        <p class="text-gray-400 leading-8">

          Skilled welding operations provide structural durability, strong joints and clean finishing quality.

        </p>

      </div>

      <!-- STEP 6 -->

      <div class="process-card bg-zinc-950 p-8 rounded-3xl border border-white/10">

        <div class="text-6xl font-extrabold text-orange-500 mb-6">
          06
        </div>

        <h3 class="text-2xl font-bold mb-4">
          Surface Preparation
        </h3>

        <p class="text-gray-400 leading-8">

          Products are prepared for corrosion resistance, durability and industrial finishing requirements.

        </p>

      </div>

      <!-- STEP 7 -->

      <div class="process-card bg-zinc-950 p-8 rounded-3xl border border-white/10">

        <div class="text-6xl font-extrabold text-orange-500 mb-6">
          07
        </div>

        <h3 class="text-2xl font-bold mb-4">
          Quality Inspection
        </h3>

        <p class="text-gray-400 leading-8">

          Every product undergoes inspection for weld quality, dimensional accuracy and structural integrity.

        </p>

      </div>

      <!-- STEP 8 -->

      <div class="process-card bg-zinc-950 p-8 rounded-3xl border border-white/10">

        <div class="text-6xl font-extrabold text-orange-500 mb-6">
          08
        </div>

        <h3 class="text-2xl font-bold mb-4">
          Export Packing
        </h3>

        <p class="text-gray-400 leading-8">

          Final products are packed securely for international shipping and overseas delivery operations.

        </p>

      </div>

    </div>

  </div>

</section>

<!-- QUALITY SECTION -->

<section class="py-28 bg-zinc-950">

  <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">

    <div>

      <img
      src="https://images.unsplash.com/photo-1509391366360-2e959784a276?q=80&w=1400&auto=format&fit=crop"
      class="rounded-3xl h-[600px] w-full object-cover">

    </div>

    <div>

      <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-5">
        Quality Commitment
      </p>

      <h2 class="text-5xl font-extrabold mb-8">

        Export-Grade Manufacturing Standards

      </h2>

      <p class="text-gray-400 leading-8 mb-8">

        From raw material inspection to final dispatch, every manufacturing stage is monitored carefully to maintain consistent industrial quality standards.

      </p>

      <div class="space-y-5 text-lg text-gray-300">

        <div>✔ Structural integrity</div>

        <div>✔ Strong welding quality</div>

        <div>✔ Dimensional precision</div>

        <div>✔ Corrosion resistance</div>

        <div>✔ Reliable finishing quality</div>

        <div>✔ Export-ready production systems</div>

      </div>

    </div>

  </div>

</section>
@endsection
