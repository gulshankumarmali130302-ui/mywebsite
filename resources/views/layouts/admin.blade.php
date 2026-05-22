@php
    $setting = \App\Models\Setting::first();
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $setting->company_name ?? '' }} </title>

    {{-- FAVICON --}}
    @if($setting && $setting->favicon)
        <link rel="icon" type="image/x-icon" 
              href="{{ asset('uploads/settings/'.$setting->favicon) }}">
    @endif

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        *{
            font-family:'Inter',sans-serif;
        }

        body{
            background:#0a0a0a;
            color:white;
        }

        .sidebar{
            background:#111111;
            border-right:1px solid rgba(255,255,255,.08);
        }

        .card{
            background:#151515;
            border:1px solid rgba(255,255,255,.06);
        }

        .menu-item:hover{
            background:#1f1f1f;
        }
    </style>

</head>

<body>

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="sidebar w-72 hidden lg:flex flex-col">

       <!-- LOGO -->
<div class="p-8 border-b border-white/10">

    @if(Auth::user()->image)

        <img
            src="{{ asset('uploads/profile/' . Auth::user()->image) }}"
            alt="Admin Logo"
            class="h-16 md:h-20 w-auto object-contain rounded-xl mb-3">

    @else

        <h1 class="text-4xl font-extrabold text-white">
            <span class="text-orange-500">METAL</span> RANGE
        </h1>

    @endif

    <p class="text-xs tracking-[3px] text-gray-400 mt-2">
        ENGINEERING PVT LTD
    </p>

</div>

       <!-- MENU -->
<nav class="flex-1 p-6 space-y-3">

    <!-- Dashboard -->
    <a href="{{ url('dashboard') }}"
    class="menu-item flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300
    {{ request()->is('dashboard') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/20' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
        
        <span class="text-xl">📊</span>
        <span class="font-medium">Dashboard</span>
    </a>

   <!-- PROFILE -->

<a href="{{ route('admin.profile.index') }}"
class="menu-item flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300
{{ request()->routeIs('admin.profile.*') 
? 'bg-orange-500 text-white shadow-lg shadow-orange-500/20' 
: 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

    <span class="text-xl">👤</span>

    <span class="font-medium">Profile</span>

</a>



<!-- CHANGE PASSWORD -->

<a href="{{ route('admin.password.edit') }}"
class="menu-item flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300
{{ request()->routeIs('admin.password.*') 
? 'bg-orange-500 text-white shadow-lg shadow-orange-500/20' 
: 'text-gray-300 hover:bg-white/5 hover:text-white' }}">

    <span class="text-xl">🔒</span>

    <span class="font-medium">Change Password</span>

</a>

    <!-- Banner -->
    <a href="{{ route('admin.banner.index') }}"
    class="menu-item flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300
    {{ request()->is('admin/banner*') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/20' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
        
        <span class="text-xl">🎞️</span>
        <span class="font-medium">Banner</span>
    </a>

    <!-- Products -->
    <a href="{{ route('admin.product.index') }}"
    class="menu-item flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300
    {{ request()->is('admin/product*') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/20' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
        
        <span class="text-xl">📦</span>
        <span class="font-medium">Products</span>
    </a>

    <!-- OEM -->
    <!-- <a href="#"
    class="menu-item flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300
    hover:bg-white/5 hover:text-white text-gray-300">
        
        <span class="text-xl">🏭</span>
        <span class="font-medium">OEM Manufacturing</span>
    </a>
 -->
    <!-- Gallery -->
    <a href="{{ route('admin.gallery.index') }}"
    class="menu-item flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300
    {{ request()->is('admin/gallery*') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/20' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
        
        <span class="text-xl">🖼️</span>
        <span class="font-medium">Gallery</span>
    </a>

    <!-- Export -->
    <!-- <a href="#"
    class="menu-item flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300
    hover:bg-white/5 hover:text-white text-gray-300">
        
        <span class="text-xl">🌍</span>
        <span class="font-medium">Export Markets</span>
    </a> -->

    <!-- Contact -->
    <a href="{{ route('admin.contact.index') }}"
    class="menu-item flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300
    {{ request()->is('admin/contact*') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/20' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
        
        <span class="text-xl">📩</span>
        <span class="font-medium">Contact Inquiries</span>
    </a>

    <!-- Settings -->
    <a href="{{ route('admin.settings.index') }}"
    class="menu-item flex items-center gap-4 px-5 py-4 rounded-2xl transition-all duration-300
    {{ request()->is('admin/settings*') ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/20' : 'text-gray-300 hover:bg-white/5 hover:text-white' }}">
        
        <span class="text-xl">⚙️</span>
        <span class="font-medium">Settings</span>
    </a>

</nav>
        <!-- LOGOUT -->
        <div class="p-6 border-t border-white/10">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button class="w-full bg-red-500 hover:bg-red-600 transition py-4 rounded-xl font-semibold">
                    Logout
                </button>

            </form>

        </div>

    </aside>

    <!-- MAIN -->
    <main class="flex-1">

        <!-- TOPBAR -->
        <header class="border-b border-white/10 bg-[#111111]">

            <div class="px-8 py-6 flex items-center justify-between">

                <div>
                    <h2 class="text-3xl font-bold">Dashboard</h2>

                    <p class="text-gray-400 mt-1">
                        Welcome back, {{ auth()->user()->name }}
                    </p>
                </div>

                <div class="h-14 w-14 rounded-full bg-orange-500 flex items-center justify-center text-xl font-bold">
                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                </div>

            </div>

        </header>

        <!-- CONTENT -->
        <section class="p-8">
            @yield('content')
        </section>

    </main>

</div>

</body>
</html>