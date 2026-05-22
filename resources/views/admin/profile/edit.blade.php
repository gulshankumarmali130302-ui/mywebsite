@extends('layouts.admin')

@section('content')

<div class="w-full px-4 md:px-8 py-10">

    <!-- HEADER -->

    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-10">

        <div>

            <h1 class="text-5xl md:text-6xl font-black text-white leading-tight">
                Edit Profile
            </h1>

            <p class="text-gray-400 text-xl mt-3">
                Update admin profile information
            </p>

        </div>

        <a
            href="{{ route('admin.profile.index') }}"
            class="bg-zinc-800 hover:bg-zinc-700 transition px-8 py-4 rounded-2xl font-bold text-white border border-white/10 w-fit">

            ← Back To Profile

        </a>

    </div>

    <!-- FORM CARD -->

    <div class="w-full bg-zinc-900 border border-white/10 rounded-[35px] shadow-2xl overflow-hidden">

        <!-- TOP BAR -->

        <div class="border-b border-white/10 px-8 md:px-12 py-8 bg-zinc-900">

            <h2 class="text-3xl font-bold text-white">
                Edit Profile Information
            </h2>

            <p class="text-gray-400 mt-2">
                Update your profile details below
            </p>

        </div>

        <!-- FORM -->

        <form
            action="{{ route('admin.profile.update', $user->id) }}"
            method="POST"
            enctype="multipart/form-data"
            class="p-8 md:p-12">

            @csrf
            @method('PUT')

            <!-- ROW -->

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">

                <!-- NAME -->

                <div>

                    <label class="block mb-3 text-lg font-semibold text-white">
                        Full Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        placeholder="Enter Full Name"
                        class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition">

                    @error('name')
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
                        value="{{ old('email', $user->email) }}"
                        placeholder="Enter Email Address"
                        class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition">

                    @error('email')
                    <p class="text-red-400 mt-3">
                        {{ $message }}
                    </p>
                    @enderror

                </div>

            </div>

            <!-- PROFILE IMAGE -->

            <div class="mb-10">

                <label class="block mb-4 text-lg font-semibold text-white">
                    Profile Image
                </label>

                <div
                    class="bg-zinc-800 border-2 border-dashed border-white/10 rounded-3xl p-14 text-center hover:border-orange-500 transition-all duration-300">

                    <input
                        type="file"
                        name="image"
                        id="image"
                        class="hidden"
                        onchange="previewImage(event)">

                    <label
                        for="image"
                        class="cursor-pointer block">

                        <div class="text-7xl mb-5">
                            👤
                        </div>

                        <h3 class="text-2xl font-bold text-white mb-3">
                            Change Profile Image
                        </h3>

                        <p class="text-gray-400 text-lg">
                            JPG, PNG, WEBP Supported
                        </p>

                    </label>

                </div>

                <!-- CURRENT IMAGE -->

                @if($user->image)
                <div class="mt-8">

                    <img
                        id="preview"
                        src="{{ asset('uploads/profile/'.$user->image) }}"
                        class="w-52 h-52 object-cover rounded-3xl border border-white/10 shadow-2xl">

                </div>
                @else
                <div class="mt-8">

                    <img
                        id="preview"
                        class="hidden w-52 h-52 object-cover rounded-3xl border border-white/10 shadow-2xl">

                </div>
                @endif

                @error('image')
                <p class="text-red-400 mt-3">
                    {{ $message }}
                </p>
                @enderror

            </div>

            <!-- BUTTONS -->

            <div class="flex flex-wrap items-center gap-5">

                <button
                    type="submit"
                    class="bg-orange-500 hover:bg-orange-600 transition-all duration-300 px-12 py-5 rounded-2xl font-black text-lg shadow-2xl text-white hover:scale-105">

                    Update Profile

                </button>

                <a
                    href="{{ route('admin.profile.index') }}"
                    class="bg-zinc-700 hover:bg-zinc-600 transition-all duration-300 px-12 py-5 rounded-2xl font-black text-lg text-white">

                    Cancel

                </a>

            </div>

        </form>

    </div>

</div>

<!-- IMAGE PREVIEW -->

<script>

    function previewImage(event)
    {
        let reader = new FileReader();

        reader.onload = function()
        {
            let output = document.getElementById('preview');

            output.src = reader.result;

            output.classList.remove('hidden');
        }

        reader.readAsDataURL(event.target.files[0]);
    }

</script>

@endsection