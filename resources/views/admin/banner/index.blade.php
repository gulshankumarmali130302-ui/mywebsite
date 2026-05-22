@extends('layouts.admin')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- HEADER -->

    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 mb-10">

        <div>

            <h1 class="text-4xl md:text-5xl font-extrabold text-white">

                Banner Management

            </h1>

            <p class="text-gray-400 mt-3 text-lg">

                Manage homepage banners & hero sections

            </p>

        </div>

        <a
            href="{{ route('admin.banner.create') }}"
            class="bg-orange-500 hover:bg-orange-600 transition-all duration-300 px-7 py-4 rounded-2xl font-bold shadow-2xl text-white hover:scale-105 w-fit">

            + Add New Banner

        </a>

    </div>



    <!-- SUCCESS ALERT -->

    @if(session('success'))

    <div
        id="success-alert"
        class="bg-green-500/20 border border-green-500 text-green-300 px-6 py-5 rounded-2xl mb-8 text-lg">

        {{ session('success') }}

    </div>

    @endif



    <!-- TABLE CARD -->

    <div class="overflow-x-auto bg-zinc-900 rounded-[35px] border border-white/10 shadow-2xl">

        <table class="w-full">

            <!-- TABLE HEAD -->

            <thead class="bg-zinc-800 text-white">

                <tr>

                    <th class="text-left px-6 py-5 text-lg font-bold">

                        ID

                    </th>

                    <th class="text-left px-6 py-5 text-lg font-bold">

                        Banner Image

                    </th>

                    <th class="text-left px-6 py-5 text-lg font-bold">

                        Title

                    </th>

                     

                    <th class="text-left px-6 py-5 text-lg font-bold">

                        Sort Order

                    </th>

                    <th class="text-left px-6 py-5 text-lg font-bold">

                        Status

                    </th>

                    <th class="text-left px-6 py-5 text-lg font-bold">

                        Actions

                    </th>

                </tr>

            </thead>



            <!-- TABLE BODY -->

            <tbody>

                @forelse($banners as $banner)

                <tr class="border-t border-white/10 hover:bg-zinc-800/50 transition-all duration-300">

                    <!-- ID -->

                    <td class="px-6 py-6 text-white font-bold">

                        #{{ $banner->id }}

                    </td>



                    <!-- IMAGE -->

                    <td class="px-6 py-6">

                        <img
                            src="{{ asset($banner->image) }}"
                            class="w-36 h-24 object-cover rounded-2xl border border-white/10 shadow-2xl">

                    </td>



                    <!-- TITLE -->

                    <td class="px-6 py-6">

                        <h2 class="text-white font-bold text-xl mb-2">

                            {{ $banner->title }}

                        </h2>

                        <p class="text-gray-400 text-sm line-clamp-2">

                            {{ $banner->sub_title }}

                        </p>

                    </td>



                    



                    <!-- SORT ORDER -->

                    <td class="px-6 py-6 text-gray-300 font-semibold">

                        {{ $banner->sort_order }}

                    </td>



                    <!-- STATUS -->

                    <td class="px-6 py-6">

                        @if($banner->status == 1)

                        <span class="bg-green-500/20 text-green-400 px-4 py-2 rounded-full text-sm font-bold">

                            Active

                        </span>

                        @else

                        <span class="bg-red-500/20 text-red-400 px-4 py-2 rounded-full text-sm font-bold">

                            Inactive

                        </span>

                        @endif

                    </td>



                    <!-- ACTIONS -->

                    <td class="px-6 py-6">

                        <div class="flex flex-wrap items-center gap-3">

                            <!-- EDIT -->

                            <a
                                href="{{ route('admin.banner.edit',$banner->id) }}"
                                class="bg-blue-500 hover:bg-blue-600 transition-all duration-300 px-5 py-3 rounded-xl font-bold text-white shadow-lg">

                                Edit

                            </a>



                            <!-- DELETE -->

                            <form
                                action="{{ route('admin.banner.destroy',$banner->id) }}"
                                method="POST"
                                class="delete-form">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="bg-red-500 hover:bg-red-600 transition-all duration-300 px-5 py-3 rounded-xl font-bold text-white shadow-lg">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7" class="text-center py-20 text-gray-400 text-xl">

                        No Banner Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>



    <!-- PAGINATION -->

    <div class="mt-10">

        {{ $banners->links() }}

    </div>

</div>



<!-- SWEET ALERT -->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
/>



<style>

/* CONFIRM BUTTON */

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



/* CANCEL BUTTON */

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

                title: 'Delete Banner?',

                html: `
                    <p style="color:#a1a1aa;font-size:16px;margin-top:10px">
                        This banner will be permanently removed.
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

                        text: 'Banner deleted successfully.',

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