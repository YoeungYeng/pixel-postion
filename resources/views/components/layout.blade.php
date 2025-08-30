<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-black text-white px-10">
<div class="p-2 space-x-2">

    {{-- logo --}}
    <nav class="flex justify-between items-center border-b py-2 border-white/5">
        <h1 class="text-3xl">
            <img class="w-[60px] h-[60px] object-cover"
                 src="{{ \Illuminate\Support\Facades\Vite::asset('resources/assets/elogo.png') }}" alt="Logo">
        </h1>

        {{-- navbar --}}
        <div class="space-x-3 font-bold">
            @guest
                <a href="#" class="text-white text-xl hover:underline">Jobs</a>
                <a href="#" class="text-white text-xl hover:underline">Careers</a>
                <a href="#" class="text-white text-xl hover:underline">Salaries</a>
                <a href="#" class="text-white text-xl hover:underline">Company</a>

            @endguest

            @auth
                <a href="#" class="text-white text-xl hover:underline">Jobs</a>
                <a href="#" class="text-white text-xl hover:underline">Careers</a>
                <a href="#" class="text-white text-xl hover:underline">Salaries</a>
                <a href="#" class="text-white text-xl hover:underline">Company</a>
            @endauth
        </div>

        {{-- post job --}}
        <div class="space-x-6 font-bold flex">
            @auth
                <form action="/logout" method="POST">
                    @csrf
                    @method('DELETE')
                    <x-forms.button>
                        Logout
                    </x-forms.button>
                </form>
                <a href="/job" class="text-white text-xl">Post Jobs</a>
            @endauth

            @guest
                <a href="/register" class="text-white text-xl hover:underline">Register</a>
                <a href="/login" class="text-white text-xl hover:underline">Login</a>
            @endguest
        </div>

    </nav>

    <main class="mt-10 max-w-[986px]  m-auto">
        {{ $slot }}
    </main>
</div>
</body>
</html>
