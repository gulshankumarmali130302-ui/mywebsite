@extends('layouts.admin')

@section('content')

<div class="w-full px-4 md:px-8 py-10">

    <!-- HEADER -->

    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-10">

        <div>

            <h1 class="text-5xl md:text-6xl font-black text-white leading-tight">
                Change Password
            </h1>

            <p class="text-gray-400 text-xl mt-3">
                Update your account password securely
            </p>

        </div>

        <a
            href="{{ route('admin.profile.index') }}"
            class="bg-zinc-800 hover:bg-zinc-700 transition px-8 py-4 rounded-2xl font-bold text-white border border-white/10 w-fit">

            ← Back To Profile

        </a>

    </div>

    <!-- SUCCESS MESSAGE -->

    @if(session('success'))

    <div
        class="bg-green-500/20 border border-green-500 text-green-300 px-6 py-5 rounded-2xl mb-8 text-lg">

        {{ session('success') }}

    </div>

    @endif

    <!-- ERROR MESSAGE -->

    @if(session('error'))

    <div
        class="bg-red-500/20 border border-red-500 text-red-300 px-6 py-5 rounded-2xl mb-8 text-lg">

        {{ session('error') }}

    </div>

    @endif

    <!-- FORM CARD -->

    <div class="w-full bg-zinc-900 border border-white/10 rounded-[35px] shadow-2xl overflow-hidden">

        <!-- TOP BAR -->

        <div class="border-b border-white/10 px-8 md:px-12 py-8 bg-zinc-900">

            <h2 class="text-3xl font-bold text-white">
                Password Information
            </h2>

            <p class="text-gray-400 mt-2">
                Fill all required password details below
            </p>

        </div>

        <!-- FORM -->

        <form
            action="{{ route('admin.password.update') }}"
            method="POST"
            class="p-8 md:p-12">

            @csrf

            <!-- OLD PASSWORD -->

            <div class="mb-8">

                <label class="block mb-3 text-lg font-semibold text-white">
                    Old Password
                </label>

                <input
                    type="password"
                    name="old_password"
                    placeholder="Enter Old Password"
                    class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition">

                @error('old_password')
                <p class="text-red-400 mt-3">
                    {{ $message }}
                </p>
                @enderror

            </div>

            <!-- NEW PASSWORD -->

            <div class="mb-8">

                <label class="block mb-3 text-lg font-semibold text-white">
                    New Password
                </label>

                <input
                    type="password"
                    name="new_password"
                    placeholder="Enter New Password"
                    class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition">

                @error('new_password')
                <p class="text-red-400 mt-3">
                    {{ $message }}
                </p>
                @enderror

            </div>

            <!-- CONFIRM PASSWORD -->

            <div class="mb-10">

                <label class="block mb-3 text-lg font-semibold text-white">
                    Confirm Password
                </label>

                <input
                    type="password"
                    name="confirm_password"
                    placeholder="Confirm New Password"
                    class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition">

                @error('confirm_password')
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

                    Update Password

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

@endsection