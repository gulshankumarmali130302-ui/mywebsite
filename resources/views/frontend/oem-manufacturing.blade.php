
@extends('layouts.app')
@section('meta_title', $setting->oem_manufacturing_tittle)

@section('meta_description', $setting->oem_manufacturing_discription)
@section('content')
<!-- HERO -->

<section class="hero-bg h-[70vh] flex items-center pt-28">

  <div class="max-w-7xl mx-auto px-6">

    <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-5">
      OEM Manufacturing
    </p>

    <h1 class="text-6xl md:text-8xl font-extrabold leading-tight mb-6">

      GLOBAL <span class="text-orange-500">OEM</span><br>
      FABRICATION SOLUTIONS

    </h1>

    <p class="text-xl text-gray-300 max-w-3xl leading-9">

      Precision-engineered fabrication systems for trailer manufacturers, transport equipment companies and industrial OEM businesses worldwide.

    </p>

  </div>

</section>

<!-- INTRO -->

<section class="py-28 bg-black">

  <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">

    <div>

      <img
      src="https://images.unsplash.com/photo-1513828583688-c52646db42da?q=80&w=1400&auto=format&fit=crop"
      class="rounded-3xl h-[600px] w-full object-cover">

    </div>

    <div>

      <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-5">
        OEM Manufacturing Support
      </p>

      <h2 class="text-5xl font-extrabold mb-8">

        Reliable Industrial Manufacturing Partner

      </h2>

      <p class="text-gray-400 leading-8 mb-8">

        Metal Range Engineering Pvt Ltd provides OEM fabrication and engineering support for global manufacturers requiring durable, precision-built fabricated products.

      </p>

      <div class="space-y-5 text-lg text-gray-300">

        <div>✔ Jig-based manufacturing systems</div>

        <div>✔ Container-optimized fabrication</div>

        <div>✔ MIG & TIG welding expertise</div>

        <div>✔ Consistent dimensional accuracy</div>

        <div>✔ Export-focused production</div>

        <div>✔ Custom engineering support</div>

      </div>

    </div>

  </div>

</section>

<!-- CAPABILITIES -->

<section class="py-28 bg-zinc-950">

  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-16">

      <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-4">
        Manufacturing Capabilities
      </p>

      <h2 class="text-5xl font-extrabold">

        What We Offer

      </h2>

    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

      <div class="card bg-black p-8 rounded-3xl border border-white/10">

        <div class="text-orange-400 text-5xl mb-6">
          ⚙️
        </div>

        <h3 class="text-2xl font-bold mb-4">
          MIG Welding
        </h3>

        <p class="text-gray-400 leading-8">

          Strong and reliable welding systems for heavy-duty fabrication applications.

        </p>

      </div>

      <div class="card bg-black p-8 rounded-3xl border border-white/10">

        <div class="text-orange-400 text-5xl mb-6">
          🔥
        </div>

        <h3 class="text-2xl font-bold mb-4">
          TIG Welding
        </h3>

        <p class="text-gray-400 leading-8">

          Precision aluminum and stainless steel welding with clean finishing quality.

        </p>

      </div>

      <div class="card bg-black p-8 rounded-3xl border border-white/10">

        <div class="text-orange-400 text-5xl mb-6">
          🏗️
        </div>

        <h3 class="text-2xl font-bold mb-4">
          Structural Fabrication
        </h3>

        <p class="text-gray-400 leading-8">

          Heavy structural steel fabrication designed for industrial durability and strength.

        </p>

      </div>

      <div class="card bg-black p-8 rounded-3xl border border-white/10">

        <div class="text-orange-400 text-5xl mb-6">
          ✂️
        </div>

        <h3 class="text-2xl font-bold mb-4">
          CNC / Plasma Cutting
        </h3>

        <p class="text-gray-400 leading-8">

          Precision material cutting systems ensuring accurate fabrication tolerances.

        </p>

      </div>

      <div class="card bg-black p-8 rounded-3xl border border-white/10">

        <div class="text-orange-400 text-5xl mb-6">
          🚛
        </div>

        <h3 class="text-2xl font-bold mb-4">
          OEM Assemblies
        </h3>

        <p class="text-gray-400 leading-8">

          Export-ready fabricated assemblies optimized for global transportation and assembly.

        </p>

      </div>

      <div class="card bg-black p-8 rounded-3xl border border-white/10">

        <div class="text-orange-400 text-5xl mb-6">
          🛡️
        </div>

        <h3 class="text-2xl font-bold mb-4">
          Quality Inspection
        </h3>

        <p class="text-gray-400 leading-8">

          Strict quality-control systems for export-grade manufacturing consistency.

        </p>

      </div>

    </div>

  </div>

</section>

<!-- WHY CHOOSE -->

<section class="py-28 bg-black">

  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-16">

      <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-4">
        Why Choose Us
      </p>

      <h2 class="text-5xl font-extrabold">

        Trusted OEM Manufacturing Partner

      </h2>

    </div>

    <div class="grid md:grid-cols-2 gap-8">

      <div class="bg-zinc-950 p-8 rounded-3xl border border-white/10">
        ✔ Export-focused production systems
      </div>

      <div class="bg-zinc-950 p-8 rounded-3xl border border-white/10">
        ✔ Skilled MIG & TIG welding teams
      </div>

      <div class="bg-zinc-950 p-8 rounded-3xl border border-white/10">
        ✔ Container-optimized manufacturing
      </div>

      <div class="bg-zinc-950 p-8 rounded-3xl border border-white/10">
        ✔ Strong dimensional accuracy
      </div>

      <div class="bg-zinc-950 p-8 rounded-3xl border border-white/10">
        ✔ Reliable production timelines
      </div>

      <div class="bg-zinc-950 p-8 rounded-3xl border border-white/10">
        ✔ Steel & aluminum fabrication expertise
      </div>

    </div>

  </div>

</section>
@endsection
