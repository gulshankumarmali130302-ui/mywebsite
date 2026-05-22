@extends('layouts.admin')

@section('content')

<div class="w-full px-4 md:px-8 py-10">

    <!-- HEADER -->

    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-10">

        <div>

            <h1 class="text-5xl md:text-6xl font-black text-white leading-tight">

                Edit Product

            </h1>

            <p class="text-gray-400 text-xl mt-3">

                Update industrial & fabrication product

            </p>

        </div>

        <a
            href="{{ route('admin.product.index') }}"
            class="bg-zinc-800 hover:bg-zinc-700 transition px-8 py-4 rounded-2xl font-bold text-white border border-white/10 w-fit">

            ← Back To Products

        </a>

    </div>



    <!-- FORM CARD -->

    <div class="w-full bg-zinc-900 border border-white/10 rounded-[35px] shadow-2xl overflow-hidden">

        <!-- TOP BAR -->

        <div class="border-b border-white/10 px-8 md:px-12 py-8 bg-zinc-900">

            <h2 class="text-3xl font-bold text-white">

                Product Information

            </h2>

            <p class="text-gray-400 mt-2">

                Update all required product details below

            </p>

        </div>



        <!-- FORM -->

        <form
            action="{{ route('admin.product.update',$product->id) }}"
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

                        Product Title

                    </label>

                    <input
                        type="text"
                        id="title"

                        name="title"
                        value="{{ old('title',$product->title) }}"
                        placeholder="Enter Product Title"
                        class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition">

                    @error('title')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                </div>



                <!-- CATEGORY -->

                <div>

                    <label class="block mb-3 text-lg font-semibold text-white">

                        Product Category

                    </label>

                    <input
                        type="text"
                        name="category"
                        value="{{ old('category',$product->category) }}"
                        placeholder="Trailer / Fabrication / Aluminum"
                        class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/20 transition">

                    @error('category')

                    <p class="text-red-400 mt-3">

                        {{ $message }}

                    </p>

                    @enderror

                </div>

            </div>
            <!-- SLUG -->

<div class="mb-8">

    <label class="block mb-3 text-lg font-semibold text-white">

        Product Slug

    </label>

    <input
        type="text"
        id="slug"
        name="slug"
        value="{{ old('slug',$product->slug) }}"
        placeholder="product-slug"
        class="w-full h-16 bg-zinc-800 text-white border border-white/10 rounded-2xl px-6 outline-none focus:border-orange-500">

    @error('slug')

    <p class="text-red-400 mt-3">

        {{ $message }}

    </p>

    @enderror

</div>

            <!-- SHORT DESCRIPTION -->

<div class="mb-8">

    <label class="block mb-3 text-lg font-semibold text-white">

        Short Description

    </label>

    <textarea
    id="Short_editor"
        name="short_discription"
        rows="4"
        placeholder="Enter Short Description"
        class="w-full bg-zinc-800 text-white border border-white/10 rounded-2xl px-5 py-4 outline-none focus:border-orange-500">{{ old('title',$product->short_discription) }}</textarea>

    @error('short_discription')

    <p class="text-red-400 mt-2">

        {{ $message }}

    </p>

    @enderror

</div>



            <!-- DESCRIPTION -->

            <div class="mb-8">

                <label class="block mb-4 text-lg font-semibold text-white">

                    Product Description

                </label>

                <div class="bg-white rounded-2xl overflow-hidden">

                    <textarea
                        id="editor"
                        name="description"
                        rows="10">{{ old('description',$product->description) }}</textarea>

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
                        value="{{ old('sort_order',$product->sort_order) }}"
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
                            {{ old('status',$product->status) == '1' ? 'selected' : '' }}>

                            Active

                        </option>

                        <option
                            value="0"
                            {{ old('status',$product->status) == '0' ? 'selected' : '' }}>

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



            <!-- IMAGE -->

            <div class="mb-10">

                <label class="block mb-4 text-lg font-semibold text-white">

                    Product Image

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

                            📦

                        </div>

                        <h3 class="text-2xl font-bold text-white mb-3">

                            Update Product Image

                        </h3>

                        <p class="text-gray-400 text-lg">

                            JPG, PNG, WEBP Supported

                        </p>

                    </label>

                </div>



                <!-- OLD IMAGE -->

                <div class="mt-8">

                    <p class="text-white font-semibold mb-4">

                        Current Image

                    </p>

                    <img
                        src="{{ asset($product->image) }}"
                        id="preview"
                        class="w-96 h-64 object-cover rounded-3xl border border-white/10 shadow-2xl">

                </div>

                 

            </div>



            <!-- BUTTONS -->

            <div class="flex flex-wrap items-center gap-5">

                <button
                    type="submit"
                    class="bg-orange-500 hover:bg-orange-600 transition-all duration-300 px-12 py-5 rounded-2xl font-black text-lg shadow-2xl text-white hover:scale-105">

                    Update Product

                </button>

                <a
                    href="{{ route('admin.product.index') }}"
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

    min-height: 200px !important;
}

/* STATUS BAR */

.cke_bottom{

    background: #fafafa !important;
}

</style>



<script>

    CKEDITOR.replace('editor', {

        height: 200,

        extraPlugins: 'justify,colorbutton,font',

        removeButtons: '',

    });

</script>

<script>

    CKEDITOR.replace('Short_editor', {

        height: 200,

        extraPlugins: 'justify,colorbutton,font',

        removeButtons: '',

    });

</script>
<script>

    let title = document.getElementById('title');

    let slug = document.getElementById('slug');

    let manualSlug = false;


    // agar user manually slug edit kare
    slug.addEventListener('keyup', function () {

        manualSlug = true;

    });


    // title se auto slug generate
    title.addEventListener('keyup', function () {

        if (manualSlug === false)
        {
            slug.value = title.value
                .toLowerCase()
                .trim()
                .replace(/&/g, '')
                .replace(/\s+/g, '-')
                .replace(/[^\w\-]+/g, '')
                .replace(/\-\-+/g, '-');
        }

    });

</script>

@endsection