<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Metal Range Engineering</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        *{
            font-family:'Inter',sans-serif;
        }

        body{
            background:black;
           overflow-y:auto;
        }

        .bg-overlay{
            background:
            linear-gradient(rgba(0,0,0,.82),rgba(0,0,0,.82)),
            url('https://images.unsplash.com/photo-1513828583688-c52646db42da?q=80&w=1600&auto=format&fit=crop');

            background-size:cover;
            background-position:center;
        }

        .glass{
            backdrop-filter:blur(18px);
            background:rgba(255,255,255,.05);
            border:1px solid rgba(255,255,255,.08);
        }

        input{
            background:rgba(255,255,255,.04);
            border:1px solid rgba(255,255,255,.08);
        }

        input:focus{
            outline:none;
            border-color:#f97316;
        }

    </style>

</head>

<body>

<div class="bg-overlay min-h-screen flex items-center justify-center px-6">

    <div class="glass w-full max-w-md rounded-3xl p-10">

        <!-- LOGO -->

        <div class="text-center mb-10">

            <h1 class="text-5xl font-extrabold text-white mb-3">

                <span class="text-orange-500">METAL</span> RANGE

            </h1>

            <p class="text-gray-400 tracking-[3px] text-sm">

                ENGINEERING PVT LTD

            </p>

        </div>

        <!-- HEADING -->

        <div class="mb-8 text-center">

            <h2 class="text-3xl font-bold text-white mb-3">

                Create Account

            </h2>

            <p class="text-gray-400">

                Register to access admin dashboard

            </p>

        </div>

        <!-- VALIDATION ERRORS -->

        @if($errors->any())

            <div class="bg-red-500/20 border border-red-500 text-red-300 px-4 py-3 rounded-xl mb-5">

                <ul class="space-y-1 text-sm">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <!-- FORM -->

        <form method="POST" action="/register" class="space-y-6">

            @csrf

            <!-- NAME -->

            <div>

                <label class="text-gray-300 text-sm block mb-3">

                    Full Name

                </label>

                <input
                type="text"
                name="name"
                placeholder="Enter your full name"
                class="w-full px-5 py-4 rounded-xl text-white">

            </div>

            <!-- EMAIL -->

            <div>

                <label class="text-gray-300 text-sm block mb-3">

                    Email Address

                </label>

                <input
                type="email"
                name="email"
                placeholder="Enter your email"
                class="w-full px-5 py-4 rounded-xl text-white">

            </div>

            <!-- PASSWORD -->

            <div>

                <label class="text-gray-300 text-sm block mb-3">

                    Password

                </label>

                <input
                type="password"
                name="password"
                placeholder="Enter your password"
                class="w-full px-5 py-4 rounded-xl text-white">

            </div>

            <!-- BUTTON -->

            <button
            class="w-full bg-orange-500 hover:bg-orange-600 transition py-4 rounded-xl font-semibold text-white">

                CREATE ACCOUNT

            </button>

        </form>

        <!-- LOGIN -->

        <div class="text-center mt-8">

            <p class="text-gray-400">

                Already have an account?

                <a href="/login" class="text-orange-500 hover:text-orange-400">

                    Login

                </a>

            </p>

        </div>

    </div>

</div>

</body>
</html>