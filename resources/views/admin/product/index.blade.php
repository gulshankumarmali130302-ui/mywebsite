@extends('layouts.admin')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- HEADER -->

    <div class="flex items-center justify-between mb-10">

        <div>

            <h1 class="text-4xl font-extrabold text-white">
                Product Management
            </h1>

            <p class="text-gray-400 mt-2">
                Manage engineering & fabrication products
            </p>

        </div>

        <a href="{{ route('admin.product.create') }}"
            class="bg-orange-500 hover:bg-orange-600 transition px-6 py-3 rounded-xl font-semibold shadow-lg text-white">

            + Add New Product

        </a>

    </div>



    <!-- SUCCESS ALERT -->

    @if(session('success'))

    <div id="success-alert"
        class="bg-green-500/20 border border-green-500 text-green-300 px-5 py-4 rounded-xl mb-8">

        {{ session('success') }}

    </div>

    @endif



    <!-- TABLE -->

    <div class="overflow-x-auto bg-zinc-900 rounded-3xl border border-white/10 shadow-2xl">

        <table class="w-full">

            <thead class="bg-zinc-800 text-white">

                <tr>

                    <th class="text-left px-6 py-5">
                        ID
                    </th>

                    <th class="text-left px-6 py-5">
                        Image
                    </th>

                    <th class="text-left px-6 py-5">
                        Title
                    </th>

                    <th class="text-left px-6 py-5">
                        Category
                    </th>

                    <th class="text-left px-6 py-5">
                        Sort Order
                    </th>

                    <th class="text-left px-6 py-5">
                        Status
                    </th>

                    <th class="text-left px-6 py-5">
                        Actions
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($products as $product)

                <tr class="border-t border-white/10 hover:bg-zinc-800/60 transition">

                    <!-- ID -->

                    <td class="px-6 py-5 font-semibold text-white">

                        #{{ $product->id }}

                    </td>



                    <!-- IMAGE -->

                    <td class="px-6 py-5">

                        <img
                            src="{{ asset($product->image) }}"
                            class="w-28 h-20 object-cover rounded-xl border border-white/10 shadow-lg">

                    </td>



                    <!-- TITLE -->

                    <td class="px-6 py-5 text-white">

                        <h2 class="font-bold text-lg">

                            {{ $product->title }}

                        </h2>

                    </td>



                    <!-- CATEGORY -->

                    <td class="px-6 py-5 text-gray-300">

                        {{ $product->category }}

                    </td>



                    <!-- SORT ORDER -->

                    <td class="px-6 py-5 text-gray-300">

                        {{ $product->sort_order }}

                    </td>



                    <!-- STATUS -->

                    <td class="px-6 py-5">

                        @if($product->status == 1)

                        <span class="bg-green-500/20 text-green-400 px-4 py-2 rounded-full text-sm font-semibold">

                            Active

                        </span>

                        @else

                        <span class="bg-red-500/20 text-red-400 px-4 py-2 rounded-full text-sm font-semibold">

                            Inactive

                        </span>

                        @endif

                    </td>



                    <!-- ACTIONS -->

                    <td class="px-6 py-5">

                        <div class="flex items-center gap-3">

                            <!-- EDIT -->

                            <a href="{{ route('admin.product.edit',$product->id) }}"
                                class="bg-blue-500 hover:bg-blue-600 transition px-5 py-2 rounded-xl font-semibold text-white shadow-lg">

                                Edit

                            </a>



                            <!-- DELETE -->

                            <form
                                action="{{ route('admin.product.destroy',$product->id) }}"
                                method="POST"
                                class="delete-form">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 transition px-5 py-2 rounded-xl font-semibold text-white shadow-lg">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7" class="text-center py-16 text-gray-400">

                        No Products Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>



    <!-- PAGINATION -->

    <div class="mt-10">

        {{ $products->links() }}

    </div>

</div>



<!-- SWEETALERT -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
/>



<style>

.swal-confirm-btn{

    background: linear-gradient(to right,#f97316,#ea580c);

    color: white;

    padding: 12px 30px;

    border-radius: 14px;

    font-weight: 700;

    margin-left: 10px;

    transition: 0.3s;
}

.swal-confirm-btn:hover{

    transform: scale(1.05);
}

.swal-cancel-btn{

    background: #27272a;

    color: white;

    padding: 12px 30px;

    border-radius: 14px;

    font-weight: 700;

    border: 1px solid rgba(255,255,255,0.1);

    transition: 0.3s;
}

.swal-cancel-btn:hover{

    background: #3f3f46;
}

</style>



<!-- DELETE ALERT -->

<script>

    const deleteForms = document.querySelectorAll('.delete-form');

    deleteForms.forEach(form => {

        form.addEventListener('submit', function(e) {

            e.preventDefault();

            Swal.fire({

                title: 'Delete Product?',

                html: `
                    <p style="color:#a1a1aa;font-size:16px;margin-top:10px">
                        This product will be permanently removed.
                    </p>
                `,

                icon: 'warning',

                background: '#18181b',

                color: '#fff',

                showCancelButton: true,

                confirmButtonText: 'Yes Delete',

                cancelButtonText: 'Cancel',

                reverseButtons: true,

                customClass: {

                    popup: 'rounded-[30px] border border-white/10 shadow-2xl',

                    title: 'text-3xl font-bold',

                    confirmButton: 'swal-confirm-btn',

                    cancelButton: 'swal-cancel-btn'

                },

                buttonsStyling: false,

                showClass: {

                    popup: `
                        animate__animated
                        animate__zoomIn
                        animate__faster
                    `
                },

                hideClass: {

                    popup: `
                        animate__animated
                        animate__zoomOut
                        animate__faster
                    `
                }

            }).then((result) => {

                if (result.isConfirmed) {

                    Swal.fire({

                        title: 'Deleted!',

                        text: 'Product deleted successfully.',

                        icon: 'success',

                        timer: 1500,

                        showConfirmButton: false,

                        background: '#18181b',

                        color: '#fff'

                    });

                    setTimeout(() => {

                        form.submit();

                    }, 1500);

                }

            });

        });

    });

</script>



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