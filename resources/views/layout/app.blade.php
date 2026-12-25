<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nusvaa</title>
    <meta name="description" content="Portfolio Nusvaa, developer Laravel, Java dan berasal dari Malang">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Nusvaa">
    <meta property="og:title" content="Nusvaa">
    <meta property="og:description" content="Portfolio Nusvaa, developer Laravel, Java dan berasal dari Malang">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:image" content="#">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Previeew webiste Nusvaa">

    {{-- Twitter / X --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Nusvaa">
    <meta name="twitter:description" content="Portfolio Nusvaa, developer Laravel, Java dan berasal dari Malang">
    <meta name="twitter:image" content="#">

    {{-- Stuff --}}
    @if (config('app.tailwind_cdn'))
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @else
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="bg-ink text-white">
    @include('components.navbar')
    <main>
        @if (View::hasSection('content'))
            @yield('content')
        @else
            <div class="flex flex-col">
                <div class="items-center min-h-screen justify-center text-center">
                    <h1 class="text-3xl font-bold mb-2">
                        Work in Progress
                    </h1>
                </div>
            </div>
        @endif
    </main>
    @include('components.footer')
    @stack('js')
</body>

</html>