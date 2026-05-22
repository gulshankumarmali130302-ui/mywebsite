@extends('layouts.admin')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- HEADER -->

    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-10">

        <div>

            <h1 class="text-4xl md:text-5xl font-extrabold text-white">

                Admin Profile

            </h1>

            <p class="text-gray-400 mt-3 text-lg">

                Manage your admin profile information

            </p>

        </div>

       <!--  <a
            href="{{ route('admin.profile.create') }}"
            class="bg-orange-500 hover:bg-orange-600 transition-all duration-300 px-7 py-4 rounded-2xl font-bold shadow-2xl text-white hover:scale-105 w-fit">

            Create Profile

        </a> -->

    </div>



    <!-- SUCCESS ALERT -->

    @if(session('success'))

    <div
        id="success-alert"
        class="bg-green-500/20 border border-green-500 text-green-300 px-6 py-5 rounded-2xl mb-8 text-lg">

        {{ session('success') }}

    </div>

    @endif



    <!-- PROFILE CARD -->

    <div class="bg-zinc-900 rounded-[35px] border border-white/10 shadow-2xl overflow-hidden">

        <!-- TOP SECTION -->

        <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-10">

            <div class="flex flex-col md:flex-row items-center gap-8">

                <!-- PROFILE IMAGE -->

                <div
                    class="w-32 h-32 rounded-full bg-white/10 border-4 border-white/20 flex items-center justify-center text-5xl font-bold text-white shadow-2xl">

                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}

                </div>

                <!-- PROFILE INFO -->

                <div>

                    <h2 class="text-4xl font-extrabold text-white mb-3">

                        {{ auth()->user()->name }}

                    </h2>

                    <p class="text-white/80 text-lg">

                        Administrator Account

                    </p>

                </div>

            </div>

        </div>



        <!-- DETAILS -->

        <div class="p-10 grid lg:grid-cols-2 gap-8">

            <!-- NAME -->

            <div
                class="bg-zinc-950 border border-white/10 rounded-3xl p-8">

                <p class="text-gray-400 text-sm uppercase tracking-widest mb-3">

                    Full Name

                </p>

                <h3 class="text-2xl font-bold text-white">

                    {{ auth()->user()->name }}

                </h3>

            </div>



            <!-- EMAIL -->

            <div
                class="bg-zinc-950 border border-white/10 rounded-3xl p-8">

                <p class="text-gray-400 text-sm uppercase tracking-widest mb-3">

                    Email Address

                </p>

                <h3 class="text-2xl font-bold text-white break-all">

                    {{ auth()->user()->email }}

                </h3>

            </div>



            <!-- CREATED -->

            <div
                class="bg-zinc-950 border border-white/10 rounded-3xl p-8">

                <p class="text-gray-400 text-sm uppercase tracking-widest mb-3">

                    Account Created

                </p>

                <h3 class="text-2xl font-bold text-white">

                    {{ auth()->user()->created_at->format('d M Y') }}

                </h3>

            </div>



            <!-- LAST UPDATE -->

            <div
                class="bg-zinc-950 border border-white/10 rounded-3xl p-8">

                <p class="text-gray-400 text-sm uppercase tracking-widest mb-3">

                    Last Updated

                </p>

                <h3 class="text-2xl font-bold text-white">

                    {{ auth()->user()->updated_at->format('d M Y') }}

                </h3>

            </div>

        </div>



        <!-- BUTTONS -->

        <div
            class="border-t border-white/10 p-8 flex flex-wrap gap-5">

            <!-- EDIT PROFILE -->

            <a
                href="{{ route('admin.profile.edit', Auth::user()->id) }}"
                class="bg-blue-500 hover:bg-blue-600 transition-all duration-300 px-7 py-4 rounded-2xl font-bold shadow-2xl text-white">

                Edit Profile

            </a>



            <!-- CHANGE PASSWORD -->

            <a
                href="{{ route('admin.password.edit') }}"
                class="bg-orange-500 hover:bg-orange-600 transition-all duration-300 px-7 py-4 rounded-2xl font-bold shadow-2xl text-white">

                Change Password

            </a>

        </div>

    </div>

</div>



<!-- SUCCESS ALERT AUTO HIDE -->

<script>

    setTimeout(() => {

        let alert = document.getElementById('success-alert');

        if(alert){

            alert.style.display = 'none';

        }

    }, 3000);

</script>

@endsection