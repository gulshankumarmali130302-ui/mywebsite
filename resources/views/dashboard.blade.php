@extends('layouts.admin')

@section('content')

<!-- STATS -->

<div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">

    <div class="card rounded-3xl p-8">

        <div class="flex items-center justify-between mb-6">

            <div class="text-5xl">
                📦
            </div>

            <span class="text-green-400 text-sm">
                +12%
            </span>

        </div>

        <h3 class="text-gray-400 mb-2">
            Total Products
        </h3>

        <h2 class="text-5xl font-bold">
            {{ $data['products'] }}

        </h2>

    </div>

    <div class="card rounded-3xl p-8">

        <div class="flex items-center justify-between mb-6">

            <div class="text-5xl">
                🖼
            </div>

            <span class="text-green-400 text-sm">
                +8%
            </span>

        </div>

        <h3 class="text-gray-400 mb-2">
            Gallery Images
        </h3>

        <h2 class="text-5xl font-bold">
            {{ $data['gallery'] }}

        </h2>

    </div>

    <div class="card rounded-3xl p-8">

        <div class="flex items-center justify-between mb-6">

            <div class="text-5xl">
                📩
            </div>

            <span class="text-green-400 text-sm">
                +24%
            </span>

        </div>

        <h3 class="text-gray-400 mb-2">
            Inquiries
        </h3>

        <h2 class="text-5xl font-bold">
            {{ $data['inquiries'] }}

        </h2>

    </div>

    <div class="card rounded-3xl p-8">

        <div class="flex items-center justify-between mb-6">

            <div class="text-5xl">
                🌍
            </div>

            <span class="text-green-400 text-sm">
                Global
            </span>

        </div>

        <h3 class="text-gray-400 mb-2">
            Export Markets
        </h3>

        <h2 class="text-5xl font-bold">
            {{ $data['exportMarkets'] }}

        </h2>

    </div>

</div>

@endsection