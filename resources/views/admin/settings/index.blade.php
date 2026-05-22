@extends('layouts.admin')

@section('content')

<div class="w-full px-4 md:px-8 py-10">

    <!-- HEADER -->

    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-10">

        <div>

            <h2 class="text-5xl md:text-6xl font-black text-white leading-tight">

                Website Settings

            </h2>

            <p class="text-gray-400 text-xl mt-3">

                Manage website content, logo, favicon & section details

            </p>

        </div>

    </div>



    <!-- SUCCESS MESSAGE -->

    @if(session('success'))

        <div class="bg-green-500/20 border border-green-500 text-green-300 px-6 py-5 rounded-2xl mb-8">

            {{ session('success') }}

        </div>

    @endif



    <!-- FORM -->

    <form
        action="/admin/settings"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-10">

        @csrf



        <!-- COMPANY INFORMATION -->

        <div class="w-full bg-zinc-900 border border-white/10 rounded-[35px] shadow-2xl overflow-hidden">

            <div class="border-b border-white/10 px-8 md:px-12 py-8">

                <h3 class="text-3xl font-bold text-white">

                    Company Information

                </h3>

                <p class="text-gray-400 mt-2">

                    Update company basic details

                </p>

            </div>



            <div class="p-8 md:p-12">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                    <!-- COMPANY NAME -->

                    <div>

                        <label class="block mb-3 text-lg font-semibold text-white">

                            Company Name

                        </label>

                        <input
                            type="text"
                            name="company_name"
                            value="{{ $setting->company_name ?? '' }}"
                            class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 outline-none focus:border-orange-500">
                            @error('company_name')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                    </div>



                    <!-- EMAIL -->

                    <div>

                        <label class="block mb-3 text-lg font-semibold text-white">

                            Email Address

                        </label>

                        <input
                            type="email"
                            name="email"
                            value="{{ $setting->email ?? '' }}"
                            class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 outline-none focus:border-orange-500">
                            @error('email')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                    </div>



                    <!-- PHONE -->

                    <div>

                        <label class="block mb-3 text-lg font-semibold text-white">

                            Phone Number

                        </label>

                        <input
                            type="text"
                            name="phone"
                            value="{{ $setting->phone ?? '' }}"
                            class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 outline-none focus:border-orange-500">
                             @error('phone')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                    </div>

                </div>



                <!-- ADDRESS -->

                <div class="mt-8">

                    <label class="block mb-3 text-lg font-semibold text-white">

                        Address

                    </label>

                    <textarea
                        name="address"
                        rows="4"
                        class="w-full bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 py-5 outline-none focus:border-orange-500">{{ $setting->address ?? '' }}</textarea>
                         @error('address')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                </div>

            </div>

        </div>



        <!-- WEBSITE IMAGES -->

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            <!-- LOGO -->

            <div class="bg-zinc-900 border border-white/10 rounded-[35px] shadow-2xl p-8">

                <h3 class="text-2xl font-bold text-white mb-6">

                    Website Logo

                </h3>

                @if(!empty($setting->logo))

                    <img
                        src="{{ asset('uploads/settings/'.$setting->logo) }}"
                        class="h-24 mb-6 rounded-2xl bg-white p-3">

                @endif

                <input
                    type="file"
                    name="logo"
                    class="w-full bg-zinc-800 border border-white/10 rounded-2xl px-5 py-4 text-white">
                    @error('logo')

        <p class="text-red-400 mt-3">

            {{ $message }}

        </p>

    @enderror

            </div>



            <!-- FAVICON -->

            <div class="bg-zinc-900 border border-white/10 rounded-[35px] shadow-2xl p-8">

                <h3 class="text-2xl font-bold text-white mb-6">

                    Website Favicon

                </h3>

                @if(!empty($setting->favicon))

                    <img
                        src="{{ asset('uploads/settings/'.$setting->favicon) }}"
                        class="h-20 w-20 mb-6 rounded-2xl bg-white p-3">

                @endif

                <input
                    type="file"
                    name="favicon"
                    class="w-full bg-zinc-800 border border-white/10 rounded-2xl px-5 py-4 text-white">

                        @error('favicon')

        <p class="text-red-400 mt-3">

            {{ $message }}

        </p>

    @enderror


            </div>

        </div>



        <!-- SECTION SETTINGS -->

        <div class="w-full bg-zinc-900 border border-white/10 rounded-[35px] shadow-2xl overflow-hidden">

            <div class="border-b border-white/10 px-8 md:px-12 py-8">

                <h3 class="text-3xl font-bold text-white">

                    Homepage Sections

                </h3>

                <p class="text-gray-400 mt-2">

                    Manage all homepage section titles & descriptions

                </p>

            </div>



            <div class="p-8 md:p-12 space-y-10">

                <!-- HOME -->

                <div class="grid md:grid-cols-2 gap-8">

                    <div>

                        <label class="block mb-3 text-lg font-semibold text-white">

                            Home Title

                        </label>

                        <input
                            type="text"
                            name="home_tittle"
                            value="{{ $setting->home_tittle ?? '' }}"
                            class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6">
                            @error('home_tittle')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                    </div>

                    <div>

                        <label class="block mb-3 text-lg font-semibold text-white">

                            Home Description

                        </label>

                        <textarea
                            name="home_description"
                            rows="4"
                            class="w-full bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 py-4">{{ $setting->home_description ?? '' }}</textarea>
                            @error('home_description')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror


                    </div>

                </div>



                <!-- ABOUT -->

                <div class="grid md:grid-cols-2 gap-8">

                    <div>

                        <label class="block mb-3 text-lg font-semibold text-white">

                            About Us Title

                        </label>

                        <input
                            type="text"
                            name="aboutus_tittle"
                            value="{{ $setting->aboutus_tittle ?? '' }}"
                            class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6">
                             @error('aboutus_tittle')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                    </div>

                    <div>

                        <label class="block mb-3 text-lg font-semibold text-white">

                            About Us Description

                        </label>

                        <textarea
                            name="aboutus_discription"
                            rows="4"
                            class="w-full bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 py-4">{{ $setting->aboutus_discription ?? '' }}</textarea>
                            @error('aboutus_discription')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                    </div>

                </div>



                <!-- PRODUCTS -->

                <div class="grid md:grid-cols-2 gap-8">

                    <div>

                        <label class="block mb-3 text-lg font-semibold text-white">

                            Products Title

                        </label>

                        <input
                            type="text"
                            name="products_tittle"
                            value="{{ $setting->products_tittle ?? '' }}"
                            class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6">
                             @error('products_tittle')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                    </div>

                    <div>

                        <label class="block mb-3 text-lg font-semibold text-white">

                            Products Description

                        </label>

                        <textarea
                            name="products_discription"
                            rows="4"
                            class="w-full bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 py-4">{{ $setting->products_discription ?? '' }}</textarea>
                            @error('products_discription')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror


                    </div>

                </div>



                <!-- OEM -->

                <div class="grid md:grid-cols-2 gap-8">

                    <div>

                        <label class="block mb-3 text-lg font-semibold text-white">

                            OEM Manufacturing Title

                        </label>

                        <input
                            type="text"
                            name="oem_manufacturing_tittle"
                            value="{{ $setting->oem_manufacturing_tittle ?? '' }}"
                            class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6">
                            @error('oem_manufacturing_tittle')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror


                    </div>

                    <div>

                        <label class="block mb-3 text-lg font-semibold text-white">

                            OEM Manufacturing Description

                        </label>

                        <textarea
                            name="oem_manufacturing_discription"
                            rows="4"
                            class="w-full bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 py-4">{{ $setting->oem_manufacturing_discription ?? '' }}</textarea>

                             @error('oem_manufacturing_discription')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror


                    </div>

                </div>



                <!-- MANUFACTURING -->

                <div class="grid md:grid-cols-2 gap-8">

                    <div>

                        <label class="block mb-3 text-lg font-semibold text-white">

                            Manufacturing Process Title

                        </label>

                        <input
                            type="text"
                            name="manufacturing_process_tittle"
                            value="{{ $setting->manufacturing_process_tittle ?? '' }}"
                            class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6">
                             @error('manufacturing_process_tittle')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                    </div>

                    <div>

                        <label class="block mb-3 text-lg font-semibold text-white">

                            Manufacturing Process Description

                        </label>

                        <textarea
                            name="manufacturing_process_discription"
                            rows="4"
                            class="w-full bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 py-4">{{ $setting->manufacturing_process_discription ?? '' }}</textarea>

                            @error('manufacturing_process_discription')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                    </div>

                </div>



                <!-- GALLERY -->

                <div class="grid md:grid-cols-2 gap-8">

                    <div>

                        <label class="block mb-3 text-lg font-semibold text-white">

                            Gallery Title

                        </label>

                        <input
                            type="text"
                            name="gallery_tittle"
                            value="{{ $setting->gallery_tittle ?? '' }}"
                            class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6">
                              @error('gallery_tittle')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                    </div>

                    <div>

                        <label class="block mb-3 text-lg font-semibold text-white">

                            Gallery Description

                        </label>

                        <textarea
                            name="gallery_discription"
                            rows="4"
                            class="w-full bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 py-4">{{ $setting->gallery_discription ?? '' }}</textarea>
                             
                              @error('gallery_discription')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                    </div>

                </div>



                <!-- EXPORT -->

                <div class="grid md:grid-cols-2 gap-8">

                    <div>

                        <label class="block mb-3 text-lg font-semibold text-white">

                            Export Markets Title

                        </label>

                        <input
                            type="text"
                            name="export_markets_tittle"
                            value="{{ $setting->export_markets_tittle ?? '' }}"
                            class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6">
                        

                         @error('export_markets_tittle')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror
                    </div>

                    <div>

                        <label class="block mb-3 text-lg font-semibold text-white">

                            Export Markets Description

                        </label>

                        <textarea
                            name="export_markets_discription"
                            rows="4"
                            class="w-full bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 py-4">{{ $setting->export_markets_discription ?? '' }}</textarea>

                              @error('export_markets_discription')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                    </div>

                </div>



                <!-- CONTACT -->

                <div class="grid md:grid-cols-2 gap-8">

                    <div>

                        <label class="block mb-3 text-lg font-semibold text-white">

                            Contact Title

                        </label>

                        <input
                            type="text"
                            name="contact_tittle"
                            value="{{ $setting->contact_tittle ?? '' }}"
                            class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6">
                       
                        @error('contact_tittle')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror
                    </div>

                    <div>

                        <label class="block mb-3 text-lg font-semibold text-white">

                            Contact Description

                        </label>

                        <textarea
                            name="contact_discription"
                            rows="4"
                            class="w-full bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 py-4">{{ $setting->contact_discription ?? '' }}</textarea>


                              @error('contact_discription')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                    </div>

                </div>

            </div>

        </div>



        <!-- BUTTON -->

        <div>

            <button
                type="submit"
                class="bg-orange-500 hover:bg-orange-600 transition-all duration-300 px-12 py-5 rounded-2xl font-black text-lg shadow-2xl text-white hover:scale-105">

                Update Settings

            </button>

        </div>

    </form>

</div>

@endsection