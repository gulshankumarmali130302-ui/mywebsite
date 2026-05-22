@extends('layouts.admin')

@section('content')

<div class="w-full px-4 md:px-8 py-10">

    <!-- HEADER -->

    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-10">

        <div>

            <h1 class="text-5xl md:text-6xl font-black text-white leading-tight">

                Edit Banner

            </h1>

            <p class="text-gray-400 text-xl mt-3">

                Update homepage hero banner

            </p>

        </div>

        <a
            href="{{ route('admin.banner.index') }}"
            class="bg-zinc-800 hover:bg-zinc-700 transition px-8 py-4 rounded-2xl font-bold text-white border border-white/10 w-fit">

            ← Back To Banners

        </a>

    </div>



    <!-- FORM CARD -->

    <div class="w-full bg-zinc-900 border border-white/10 rounded-[35px] shadow-2xl overflow-hidden">

        <!-- TOP BAR -->

        <div class="border-b border-white/10 px-8 md:px-12 py-8 bg-zinc-900">

            <h2 class="text-3xl font-bold text-white">

                Banner Information

            </h2>

            <p class="text-gray-400 mt-2">

                Update all required banner details below

            </p>

        </div>



        <!-- FORM -->

        <form
            action="{{ route('admin.banner.update',$banner->id) }}"
            method="POST"
            enctype="multipart/form-data"
            class="p-8 md:p-12">

            @csrf
            @method('PUT')



            <!-- ROW -->

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">

                <!-- TITLE -->

                <div>

                    <label class="block mb-3 text-lg font-semibold text-white">

                        Banner Title

                    </label>

                    <input
                        type="text"
                        name="title"
                        value="{{ old('title',$banner->title) }}"
                        placeholder="Enter Banner Title"
                        class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition">

                    @error('title')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                </div>



                <!-- SUB TITLE -->

                <div>

                    <label class="block mb-3 text-lg font-semibold text-white">

                        Banner Subtitle

                    </label>

                    <input
                        type="text"
                        name="sub_title"
                        value="{{ old('sub_title',$banner->sub_title) }}"
                        placeholder="Industrial & Engineering Solutions"
                        class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition">

                    @error('sub_title')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                </div>

            </div>



           



            <!-- DESCRIPTION -->

            <div class="mb-8">

                <label class="block mb-4 text-lg font-semibold text-white">

                    Banner Description

                </label>

                <div class="bg-white rounded-2xl overflow-hidden">

                    <textarea
                        id="editor"
                        name="description"
                        rows="10">{{ old('description',$banner->description) }}</textarea>

                </div>

                @error('description')

                <p class="text-red-400 mt-3">

                    {{ $message }}

                </p>

                @enderror

            </div>



           



            <!-- ROW -->

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">

                <!-- SORT ORDER -->

                <div>

                    <label class="block mb-3 text-lg font-semibold text-white">

                        Sort Order

                    </label>

                    <input
                        type="number"
                        name="sort_order"
                        value="{{ old('sort_order',$banner->sort_order) }}"
                        placeholder="1"
                        class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition">

                    @error('sort_order')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                </div>



                <!-- STATUS -->

                <div>

                    <label class="block mb-3 text-lg font-semibold text-white">

                        Status

                    </label>

                    <select
                        name="status"
                        class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition">

                        <option value="">

                            Select Status

                        </option>

                        <option
                            value="1"
                            {{ old('status',$banner->status) == '1' ? 'selected' : '' }}>

                            Active

                        </option>

                        <option
                            value="0"
                            {{ old('status',$banner->status) == '0' ? 'selected' : '' }}>

                            Inactive

                        </option>

                    </select>

                    @error('status')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                </div>

            </div>



           <!-- IMAGE SECTION -->

<div class="mb-10">

    <!-- IMAGE UPLOAD FULL WIDTH -->

    <div class="w-full mb-8">

        <label class="block mb-4 text-lg font-semibold text-white">

            Change Banner Image

        </label>

        <div
            class="bg-zinc-800 border-2 border-dashed border-white/10 rounded-3xl p-14 text-center hover:border-orange-500 transition-all duration-300 min-h-[320px] flex items-center justify-center">

            <input
                type="file"
                name="image"
                id="image"
                class="hidden"
                onchange="previewImage(event)">

            <label
                for="image"
                class="cursor-pointer block w-full">

                <div class="text-7xl mb-5">

                    📦

                </div>

                <h3 class="text-3xl font-bold text-white mb-3">

                    Upload New Banner

                </h3>

                <p class="text-gray-400 text-lg">

                    JPG, PNG, WEBP Supported

                </p>

            </label>

        </div>

        

    </div>



    <!-- CURRENT IMAGE -->

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">

        <div class="md:col-span-4">

            <label class="block mb-4 text-lg font-semibold text-white">

                Current Banner

            </label>

            <div class="bg-zinc-800 border border-white/10 rounded-3xl p-5">

                <img
                    src="{{ asset($banner->image) }}"
                    id="preview"
                    class="w-full h-[300px] object-cover rounded-2xl shadow-2xl">

            </div>

        </div>

    </div>

</div>


            <!-- BUTTONS -->

            <div class="flex flex-wrap items-center gap-5">

                <button
                    type="submit"
                    class="bg-orange-500 hover:bg-orange-600 transition-all duration-300 px-12 py-5 rounded-2xl font-black text-lg shadow-2xl text-white hover:scale-105">

                    Update Banner

                </button>

                <a
                    href="{{ route('admin.banner.index') }}"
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
        }

        reader.readAsDataURL(event.target.files[0]);
    }

</script>



<!-- CKEDITOR -->

<script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>

<style>

/* WARNING HIDE */

.cke_notifications_area{

    display: none !important;
}

/* FULL WIDTH FIX */

.cke{

    width: 100% !important;

    border-radius: 18px !important;

    overflow: hidden;
}

/* TOOLBAR */

.cke_top{

    background: #f4f4f5 !important;

    border-bottom: 1px solid #e4e4e7 !important;
}

/* EDITOR BODY */

.cke_contents{

    min-height: 220px !important;
}

/* STATUS BAR */

.cke_bottom{

    background: #fafafa !important;
}

</style>



<script>

    CKEDITOR.replace('editor', {

        height: 220,

        extraPlugins: 'justify,colorbutton,font',

        removeButtons: '',

    });

</script>

@endsection