<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>
        @yield('meta_title', $setting->company_name ?? 'Metal Range')
    </title>

    <meta name="description"
          content="@yield('meta_description', $setting->company_name ?? '')">

    <!-- OPEN GRAPH -->

    <meta property="og:title"
          content="@yield('meta_title', $setting->company_name ?? '')">

    <meta property="og:description"
          content="@yield('meta_description', $setting->company_name ?? '')">

    <meta property="og:image"
          content="{{ asset('uploads/settings/' . $setting->logo) }}">

    @if(!empty($setting->favicon))

        <link rel="icon"
              type="image/png"
              href="{{ asset('uploads/settings/' . $setting->favicon) }}">

    @endif

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>

        *{
            font-family: 'Inter', sans-serif;
        }

        html{
            scroll-behavior:smooth;
        }

        body{
            background:black;
            color:white;
            overflow-x:hidden;
        }

        .hero-bg{
            background:
            linear-gradient(rgba(0,0,0,.75),rgba(0,0,0,.75)),
            url('https://images.unsplash.com/photo-1517048676732-d65bc937f952?q=80&w=1600&auto=format&fit=crop');

            background-size:cover;
            background-position:center;
        }

        .glass{
            backdrop-filter:blur(12px);
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.08);
        }

        .service-card:hover{
            transform:translateY(-10px);
            transition:.4s ease;
        }

    </style>

</head>

<body>

<!-- NAVBAR -->

<header class="fixed top-0 left-0 w-full z-50 bg-black/80 backdrop-blur-lg border-b border-white/10">

    <div class="max-w-7xl mx-auto px-4 md:px-6 py-3 md:py-5 flex items-center justify-between">

        <!-- LOGO -->

        <div>

            <a href="{{ route('home') }}">

                <img
                    src="{{ asset('uploads/settings/'.$setting->logo) }}"
                    class="h-12 md:h-20 lg:h-24 w-auto object-contain"
                    alt="Logo" />

            </a>

        </div>

        <!-- DESKTOP MENU -->

        <nav class="hidden md:flex items-center gap-8 font-medium text-sm">

            <a href="{{ route('home') }}"
               class="hover:text-orange-500 transition">

                HOME

            </a>

            <a href="{{ route('about') }}"
               class="hover:text-orange-500 transition">

                ABOUT US

            </a>

            <a href="{{ route('product') }}"
               class="hover:text-orange-500 transition">

                PRODUCTS

            </a>

            <a href="{{ route('oem.manufacturing') }}"
               class="hover:text-orange-500 transition">

                OEM

            </a>

            <a href="{{ route('manufacturing.process') }}"
               class="hover:text-orange-500 transition">

                PROCESS

            </a>

            <a href="{{ route('gallery') }}"
               class="hover:text-orange-500 transition">

                GALLERY

            </a>

            <a href="{{ route('export.markets') }}"
               class="hover:text-orange-500 transition">

                EXPORT

            </a>

            <a href="{{ route('contact') }}"
               class="hover:text-orange-500 transition">

                CONTACT

            </a>

        </nav>

        <!-- BUTTON -->

        <a href="{{ route('contact') }}"
           class="hidden md:inline-block bg-orange-500 hover:bg-orange-600 transition px-7 py-3 rounded-lg font-semibold">

            GET A QUOTE

        </a>

        <!-- MOBILE BUTTON -->

        <button id="menuBtn"
                class="md:hidden text-2xl text-white focus:outline-none">

            ☰

        </button>

    </div>

    <!-- MOBILE MENU -->

    <div id="mobileMenu"
         class="hidden md:hidden px-6 pb-5 bg-black border-t border-white/10 transition-all duration-300">

        <div class="flex flex-col gap-5 text-sm font-medium pt-5">

            <a href="{{ route('home') }}"
               class="hover:text-orange-500">

                HOME

            </a>

            <a href="{{ route('about') }}"
               class="hover:text-orange-500">

                ABOUT US

            </a>

            <a href="{{ route('product') }}"
               class="hover:text-orange-500">

                PRODUCTS

            </a>

            <a href="{{ route('gallery') }}"
               class="hover:text-orange-500">

                GALLERY

            </a>

            <a href="{{ route('contact') }}"
               class="hover:text-orange-500">

                CONTACT

            </a>

            <a href="{{ route('contact') }}"
               class="bg-orange-500 text-center py-3 rounded-lg font-semibold">

                GET A QUOTE

            </a>

        </div>

    </div>

</header>

<!-- PAGE CONTENT -->

@yield('content')

<!-- FOOTER -->

<footer class="bg-black border-t border-white/10 pt-20">

    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-12 pb-16">

        <!-- COL 1 -->

        <div>

            <a href="{{ route('home') }}">

                <img
                    src="{{ asset('uploads/settings/'.$setting->logo) }}"
                    class="h-20 md:h-28 lg:h-32 w-auto object-contain drop-shadow-lg"
                    alt="Logo" />

            </a>

            <p class="text-gray-400 leading-8 mt-6">

                {{ $setting->home_description ?? 'Default description here' }}

            </p>

        </div>

        <!-- COL 2 -->

        <div>

            <h3 class="text-2xl font-bold mb-6">

                Quick Links

            </h3>

            <div class="space-y-4 text-gray-400">

                <a href="{{ route('home') }}"
                   class="block hover:text-orange-500 transition">

                    Home

                </a>

                <a href="{{ route('about') }}"
                   class="block hover:text-orange-500 transition">

                    About

                </a>

                <a href="{{ route('product') }}"
                   class="block hover:text-orange-500 transition">

                    Products

                </a>

                <a href="{{ route('gallery') }}"
                   class="block hover:text-orange-500 transition">

                    Gallery

                </a>

                <a href="{{ route('contact') }}"
                   class="block hover:text-orange-500 transition">

                    Contact

                </a>

            </div>

        </div>

        <!-- COL 3 -->

        <div>

            <h3 class="text-2xl font-bold mb-6">

                Products

            </h3>

            <div class="space-y-4 text-gray-400">

                @foreach($footerProducts as $product)

                    <a href="{{ route('product.details', $product->slug) }}"
                       class="block hover:text-orange-500 transition">

                        {{ $product->title }}

                    </a>

                @endforeach

            </div>

        </div>

        <!-- COL 4 -->

        <div>

            <h3 class="text-2xl font-bold mb-6">

                Contact

            </h3>

            <div class="space-y-4 text-gray-400">

                <!-- LOCATION -->

                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($setting->address ?? '') }}"
                   target="_blank"
                   class="flex items-center gap-3 hover:text-orange-400 transition">

                    <span>📍</span>

                    <span>{{ $setting->address ?? '' }}</span>

                </a>

                <!-- PHONE -->

                <a href="tel:{{ $setting->phone ?? '' }}"
                   class="flex items-center gap-3 hover:text-orange-400 transition">

                    <span>📞</span>

                    <span>{{ $setting->phone ?? '' }}</span>

                </a>

                <!-- EMAIL -->

                <a href="mailto:{{ $setting->email ?? '' }}"
                   class="flex items-center gap-3 hover:text-orange-400 transition">

                    <span>✉</span>

                    <span>{{ $setting->email ?? '' }}</span>

                </a>

            </div>

        </div>

    </div>

    <div class="border-t border-white/10 py-6 text-center text-gray-500">

        © 2026 {{ $setting->company_name ?? 'Company' }}. All Rights Reserved.

    </div>

</footer>

<!-- MOBILE MENU JS -->

<script>

    const menuBtn = document.getElementById('menuBtn');

    const mobileMenu = document.getElementById('mobileMenu');

    menuBtn.addEventListener('click', () => {

        mobileMenu.classList.toggle('hidden');

    });

</script>

<!-- JQUERY -->

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- CONTACT AJAX -->

<script>

$('#contactForm').submit(function(e){

    e.preventDefault();

    $('#submitBtn').html('Sending...');

    $('.text-red-500').html('');

    $.ajax({

        url: $(this).attr('action'),

        type: 'POST',

        data: $(this).serialize(),

        success:function(response){

            $('#successMsg')
                .removeClass('hidden')
                .html(response.message);

            $('#contactForm')[0].reset();

            $('#submitBtn').html('SEND MESSAGE');

            setTimeout(() => {

                $('#successMsg').addClass('hidden');

            }, 3000);

        },

        error:function(xhr){

            $('#submitBtn').html('SEND MESSAGE');

            if(xhr.status == 422){

                let errors = xhr.responseJSON.errors;

                if(errors.name){
                    $('#nameError').html(errors.name[0]);
                }

                if(errors.email){
                    $('#emailError').html(errors.email[0]);
                }

                if(errors.phone){
                    $('#phoneError').html(errors.phone[0]);
                }

                if(errors.message){
                    $('#messageError').html(errors.message[0]);
                }

            }else{

                $('#errorMsg')
                    .removeClass('hidden')
                    .html('Something went wrong');

            }

        }

    });

});

</script>

</body>
</html>