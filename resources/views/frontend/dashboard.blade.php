@extends('layouts.app')

 
@section('meta_title', $setting->home_tittle)

@section('meta_description', $setting->home_description)


@section('content')


<!-- HERO -->
@if(session('success'))
<div id="toast"
     class="fixed top-6 right-6 z-50 w-[350px] bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-2xl shadow-2xl overflow-hidden animate-slide">

  <div class="flex items-start gap-4 p-5">

    <!-- ICON -->
    <div class="text-2xl">
      ✅
    </div>

    <!-- CONTENT -->
    <div class="flex-1">
      <h3 class="font-bold text-lg">Success!</h3>
      <p class="text-sm text-white/90 mt-1">
        {{ session('success') }}
      </p>
    </div>

    <!-- CLOSE -->
    <button onclick="document.getElementById('toast').remove()"
            class="text-white/80 hover:text-white text-xl">
      ✖
    </button>

  </div>

  <!-- progress bar -->
  <div class="h-1 bg-white/30">
    <div class="h-full bg-white animate-progress"></div>
  </div>

</div>
@endif
<style>@keyframes slide {
  from {
    transform: translateX(120%);
    opacity: 0;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
}

.animate-slide {
  animation: slide 0.5s ease-out;
}

@keyframes progress {
  from {
    width: 100%;
  }
  to {
    width: 0%;
  }
}

.animate-progress {
  animation: progress 3s linear forwards;
}</style>




<section id="home" class="hero-bg min-h-screen flex items-center pt-24 md:pt-28 overflow-hidden">
  <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">

    <!-- LEFT -->

    <div>

      <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-5">

        Welcome to Metal Range Engineering Pvt Ltd

      </p>

      <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-extrabold leading-tight mb-6 md:mb-8">

        Precision <span class="text-orange-500">Engineering</span><br>
        For Global Manufacturing

      </h1>

      <p class="text-gray-300 text-base md:text-lg leading-7 md:leading-8 mb-8 md:mb-10 max-w-2xl">

        Metal Range Engineering Pvt Ltd is a trusted Indian fabrication and engineering company manufacturing export-quality trailer structures, aluminum products, bull bars and heavy-duty steel assemblies for global industrial markets.

      </p>

      <div class="flex flex-col sm:flex-row gap-4 sm:gap-5">

        <a href="{{ route('about') }}"
        class="bg-orange-500 hover:bg-orange-600 px-8 py-4 rounded-lg font-semibold transition">

          Explore Services

        </a>

        <a href="{{ route('about') }}"
        class="border border-white/20 hover:bg-white hover:text-black px-8 py-4 rounded-lg font-semibold transition">

          About Company

        </a>

      </div>

    </div>
<style>
  .glass {
  background: rgba(255,255,255,0.05);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255,255,255,0.1);
  transition: 0.3s ease;
}

.glass:hover {
  transform: translateY(-5px);
}
</style>
   <!-- RIGHT STATS -->
<div class="grid grid-cols-2 gap-6">

  <div class="glass p-6 rounded-3xl">
    <h2 class="text-5xl font-bold text-orange-400 mb-2">15+</h2>
    <p class="text-gray-300">Years Experience</p>
  </div>

  <div class="glass p-6 rounded-3xl">
    <h2 class="text-5xl font-bold text-orange-400 mb-2">500+</h2>
    <p class="text-gray-300">Completed Projects</p>
  </div>

  <div class="glass p-6 rounded-3xl">
    <h2 class="text-5xl font-bold text-orange-400 mb-2">98%</h2>
    <p class="text-gray-300">Client Satisfaction</p>
  </div>

  <div class="glass p-6 rounded-3xl">
    <h2 class="text-5xl font-bold text-orange-400 mb-2">24/7</h2>
    <p class="text-gray-300">Technical Support</p>
  </div>

</div>

    </div>

  </div>

</section>

<!-- ABOUT -->

<section class="py-28 bg-zinc-950">

  <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">

    <div>

      <img
      src="https://images.unsplash.com/photo-1513828583688-c52646db42da?q=80&w=1400&auto=format&fit=crop"
      class="rounded-3xl shadow-2xl h-[600px] w-full object-cover">

    </div>

    <div>

      <p class="uppercase tracking-[2px] md:tracking-[4px] text-orange-400 text-xs md:text-sm mb-4 md:mb-5">

        About Company

      </p>

      <h2 class="text-4xl md:text-5xl font-extrabold leading-tight mb-8">

        Engineering Future Through Innovation

      </h2>

      <p class="text-gray-400 leading-8 mb-8">

        We combine modern fabrication technology with skilled workmanship to deliver high-quality steel and aluminum products for international markets.

      </p>

      <div class="grid sm:grid-cols-2 gap-5">

        <div class="bg-black p-5 rounded-2xl border border-white/10">

          <h3 class="font-bold text-xl mb-2">
            Precision Engineering
          </h3>

          <p class="text-gray-400 text-sm">
            High-strength fabrication systems with global manufacturing standards.
          </p>

        </div>

        <div class="bg-black p-5 rounded-2xl border border-white/10">

          <h3 class="font-bold text-xl mb-2">
            Export Quality
          </h3>

          <p class="text-gray-400 text-sm">
            Reliable production consistency and international-grade fabrication quality.
          </p>

        </div>

      </div>

    </div>

  </div>

</section>

<!-- SERVICES -->

<section id="services" class="py-28 bg-black">

  <div class="max-w-7xl mx-auto px-6">

    <div class="text-center mb-16">

      <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-4">

        Our Services

      </p>

      <h2 class="text-4xl md:text-5xl font-extrabold">

        What We Manufacture

      </h2>

    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

      <!-- CARD 1 -->

      <div class="service-card bg-zinc-950 p-8 rounded-3xl border border-white/10 transition duration-500">

        <div class="text-orange-400 text-5xl mb-6">
          🚛
        </div>

        <h3 class="text-2xl font-bold mb-4">
          Trailer Structures
        </h3>

        <p class="text-gray-400 leading-7">

          We manufacture strong and reliable trailer chassis and transport structures for international markets.

        </p>

      </div>

      <!-- CARD 2 -->

      <div class="service-card bg-zinc-950 p-8 rounded-3xl border border-white/10 transition duration-500">

        <div class="text-orange-400 text-5xl mb-6">
          🏗️
        </div>

        <h3 class="text-2xl font-bold mb-4">
          Steel Fabrication
        </h3>

        <p class="text-gray-400 leading-7">

          Heavy-duty steel fabrication solutions designed for industrial strength and long-term durability.

        </p>

      </div>

      <!-- CARD 3 -->

      <div class="service-card bg-zinc-950 p-8 rounded-3xl border border-white/10 transition duration-500">

        <div class="text-orange-400 text-5xl mb-6">
          ⚙️
        </div>

        <h3 class="text-2xl font-bold mb-4">
          Aluminum Products
        </h3>

        <p class="text-gray-400 leading-7">

          High-quality aluminum fabricated products with precision engineering and export-grade finishing.

        </p>

      </div>

    </div>

  </div>

</section>

<!-- PROJECTS -->

<section id="projects" class="py-28 bg-zinc-950">

  <div class="max-w-7xl mx-auto px-6">

    <div class="flex flex-col md:flex-row justify-between items-center mb-16 gap-6">

      <div>

        <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-3">

          Recent Projects

        </p>

        <h2 class="text-4xl md:text-5xl font-extrabold">

          Manufacturing Excellence

        </h2>

      </div>

      <button class="bg-orange-500 hover:bg-orange-600 px-7 py-3 rounded-lg font-semibold transition">
 <a href="manufacturing-process.html">
        View Projects
      </a>

      </button>

    </div>

    <div class="grid lg:grid-cols-3 gap-8">

      <div class="overflow-hidden rounded-3xl group relative">
        <a href="manufacturing-process.html">
        <img
        src="https://images.unsplash.com/photo-1509391366360-2e959784a276?q=80&w=1400&auto=format&fit=crop"
        class="h-[450px] w-full object-cover group-hover:scale-110 transition duration-700">
</a>
      </div>

      <div class="overflow-hidden rounded-3xl group relative">
<a href="manufacturing-process.html">
        <img
        src="https://images.unsplash.com/photo-1513828583688-c52646db42da?q=80&w=1400&auto=format&fit=crop"
        class="h-[450px] w-full object-cover group-hover:scale-110 transition duration-700">
</a>
      </div>

      <div class="overflow-hidden rounded-3xl group relative">
<a href="manufacturing-process.html">
        <img
        src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?q=80&w=1400&auto=format&fit=crop"
        class="h-[450px] w-full object-cover group-hover:scale-110 transition duration-700">
</a>
      </div>

    </div>

  </div>

</section>

<!-- CONTACT -->

<section id="contact" class="py-28 bg-black">

  <div class="max-w-5xl mx-auto px-6 text-center">

    <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-4">

      Contact Us

    </p>

    <h2 class="text-4xl md:text-5xl font-extrabold mb-6">

      Let’s Build Something Great

    </h2>

    <p class="text-gray-400 max-w-2xl mx-auto leading-8 mb-12">

      Contact our expert engineering team today for consultation, planning and manufacturing solutions.

    </p>
    <div id="successMsg"
     class="hidden mb-6 bg-green-500/20 border border-green-500 text-green-400 px-5 py-4 rounded-2xl">
</div>

<div id="errorMsg"
     class="hidden mb-6 bg-red-500/20 border border-red-500 text-red-400 px-5 py-4 rounded-2xl">
</div>

    <form id="contactForm"
  action="{{ route('contact.store') }}" method="POST"  class="grid md:grid-cols-2 gap-6 text-left">
       @csrf

      <div class="space-y-1">
    <input name="name" type="text" placeholder="Your Name"
        class="w-full bg-zinc-950 border border-white/10 rounded-2xl px-5 py-4 outline-none focus:border-orange-500">
        <p id="nameError" class="text-red-500 text-sm mt-2"></p>

    
</div>
          

      <div class="space-y-1">
    <input name="email" type="email" placeholder="Your Email"
        class="w-full bg-zinc-950 border border-white/10 rounded-2xl px-5 py-4 outline-none focus:border-orange-500">
        <p id="emailError" class="text-red-500 text-sm mt-2"></p>

     
</div>

      <input name="phone" type="text" placeholder="Phone Number"
      class="bg-zinc-950 border border-white/10 rounded-2xl px-5 py-4 outline-none focus:border-orange-500 md:col-span-2">
      <p id="phoneError" class="text-red-500 text-sm mt-2"></p>
 

      <textarea name="message" rows="6" placeholder="Write Message"
      class="bg-zinc-950 border border-white/10 rounded-2xl px-5 py-4 outline-none focus:border-orange-500 md:col-span-2"></textarea>
        <p id="messageError" class="text-red-500 text-sm mt-2"></p>

      <button  id="submitBtn"
type="submit" class="bg-orange-500 hover:bg-orange-600 px-8 py-4 rounded-lg font-semibold transition md:col-span-2 w-fit">

        Send Message

      </button>

    </form>

  </div>

</section>
 
 
 @endsection
 