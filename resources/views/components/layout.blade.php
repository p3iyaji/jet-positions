<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jet Positions</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:ital,wght@0,100;1,100&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-black font-sans">
    <div class="px-10">
        <nav class="flex justify-between items-center py-4">
            <div>
                <a href="/">
                    <img src="{{ Vite::asset(asset: 'resources/images/RealPay.png') }}" width="200" alt="">
                </a>
            </div>
            <div class="text-white space-x-6 font-semibold">
                <a href="/">Jobs</a>
                <a href="#">Careers</a>
                <a href="#">Salaries</a>
                <a href="#">Companies</a>
            </div>
            @auth
            <div class="flex justify-between space-x-4 items-center text-white">
                <a href="/jobs/create">Post a Job</a>
                <x-forms.form method="POST" action="/logout">
                    @method('DELETE')
                    <x-forms.button href="#">Logout</x-forms.button>
                </x-forms.form>
            </div>
            @endauth

            @guest
            <div class="flex justify-between space-x-4 items-center text-white">
                <a href="/login">Sign In</a>
                <a href="/register">Register</a>
            </div>
            @endguest

        </nav>

        <main class="mt-10 max-w-[986px] text-white mx-auto">
            {{ $slot }}
        </main>
    </div>
</body>

</html>