@extends('layouts.app')
 @section('meta_title', $setting->contact_tittle)

@section('meta_description', $setting->contact_discription)
@section('content') 



@php
    $setting = \App\Models\Setting::first();
@endphp

<section class="hero-bg h-[70vh] flex items-center pt-28">

  <div class="max-w-7xl mx-auto px-6">

    <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-5">
      Contact Us
    </p>

    <h1 class="text-6xl md:text-8xl font-extrabold leading-tight mb-6">
      LET'S BUILD <span class="text-orange-500">TOGETHER</span>
    </h1>

    <p class="text-xl text-gray-300 max-w-3xl leading-9">
      Contact Metal Range Engineering Pvt Ltd for OEM fabrication, trailer manufacturing, aluminum products and industrial engineering solutions.
    </p>

  </div>

</section>

<!-- CONTACT SECTION -->
<section id="contact-form" class="py-28 bg-black">

  <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16">

    <!-- LEFT -->
    <div>

      <p class="uppercase tracking-[4px] text-orange-400 text-sm mb-5">
        Get In Touch
      </p>

      <h2 class="text-5xl font-extrabold mb-8">
        Contact Our Team
      </h2>

      <p class="text-gray-400 leading-8 mb-10">
        For export inquiries, OEM manufacturing support, aluminum fabrication and custom engineering projects, contact our professional team.
      </p>

      <div class="space-y-8">

    <!-- LOCATION -->
    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($setting->address ?? 'India') }}"
       target="_blank"
       class="flex gap-5 group hover:bg-white/5 p-4 rounded-2xl transition duration-300">

        <div class="text-3xl group-hover:scale-110 transition">
            📍
        </div>

        <div>
            <h3 class="text-xl font-bold mb-2 group-hover:text-orange-400 transition">
                Location
            </h3>

            <div class="text-gray-400">
                {{ $setting->address ?? 'India' }}
            </div>
        </div>

    </a>

    <!-- PHONE -->
    <a href="tel:{{ $setting->phone ?? '+919876543210' }}"
       class="flex gap-5 group hover:bg-white/5 p-4 rounded-2xl transition duration-300">

        <div class="text-3xl group-hover:scale-110 transition">
            📞
        </div>

        <div>
            <h3 class="text-xl font-bold mb-2 group-hover:text-orange-400 transition">
                Phone
            </h3>

            <div class="text-gray-400">
                {{ $setting->phone ?? '+91 9876543210' }}
            </div>
        </div>

    </a>

    <!-- EMAIL -->
    <a href="mailto:{{ $setting->email ?? 'info@metalrange.com' }}"
       class="flex gap-5 group hover:bg-white/5 p-4 rounded-2xl transition duration-300">

        <div class="text-3xl group-hover:scale-110 transition">
            ✉
        </div>

        <div>
            <h3 class="text-xl font-bold mb-2 group-hover:text-orange-400 transition">
                Email
            </h3>

            <div class="text-gray-400">
                {{ $setting->email ?? 'info@metalrange.com' }}
            </div>
        </div>

    </a>

</div>
</div>

    <!-- RIGHT FORM -->
    <div class="bg-zinc-950 border border-white/10 rounded-3xl p-10">

      <h3 class="text-3xl font-bold mb-8">
        Send Inquiry
      </h3>
<div id="successMsg"
     class="hidden mb-6 bg-green-500/20 border border-green-500 text-green-400 px-5 py-4 rounded-2xl">
</div>

<div id="errorMsg"
     class="hidden mb-6 bg-red-500/20 border border-red-500 text-red-400 px-5 py-4 rounded-2xl">
</div>
      <form  id="contactForm"
 action="{{ route('contact.store') }}" method="POST" class="space-y-6">
        @csrf

       <input type="text" name="name" placeholder="Your Name"
class="w-full bg-zinc-950 border border-white/10 rounded-2xl px-5 py-4 outline-none focus:border-orange-500">
<p id="nameError" class="text-red-500 text-sm mt-2"></p>
 
               <input type="email" name="email" placeholder="Your Email"
class="w-full bg-zinc-950 border border-white/10 rounded-2xl px-5 py-4 outline-none focus:border-orange-500">
<p id="emailError" class="text-red-500 text-sm mt-2"></p>
 

               <input type="tel" name="phone" placeholder="Phone Number"
        class="w-full bg-zinc-950 border border-white/10 rounded-2xl px-5 py-4 outline-none focus:border-orange-500">
        <p id="phoneError" class="text-red-500 text-sm mt-2"></p>

         

               <textarea name="message" rows="6" placeholder="Write Your Message"
        class="w-full bg-zinc-950 border border-white/10 rounded-2xl px-5 py-4 outline-none focus:border-orange-500"></textarea>
        <p id="messageError" class="text-red-500 text-sm mt-2"></p>

         

        <button
        id="submitBtn"

          type="submit"
          class="bg-orange-500 hover:bg-orange-600 transition px-8 py-4 rounded-xl font-semibold w-full"
        >
          SEND MESSAGE
        </button>

      </form>

    </div>

  </div>

</section>
 
<section class="py-24 bg-zinc-950 border-y border-white/10">

  <div class="max-w-5xl mx-auto px-6 text-center">

    <h2 class="text-5xl font-extrabold mb-6">
      Global Manufacturing Support
    </h2>

    <p class="text-gray-400 text-lg leading-8 mb-10">
      We support OEM businesses, trailer manufacturers, transport companies and industrial engineering projects across global markets.
    </p>

    <a href="mailto:{{ $setting->email ?? 'info@metalrangeengineering.com' }}"
   class="bg-orange-500 hover:bg-orange-600 transition px-10 py-4 rounded-lg font-semibold inline-block">
  
   Email Us Now

</a>

  </div>

</section>
@endsection

  

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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

            $('#successMsg').removeClass('hidden')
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

                $('#errorMsg').removeClass('hidden')
                              .html('Something went wrong');

            }

        }

    });

});

</script>

 