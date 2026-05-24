<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('vipta.brand_name')) | USA to Zimbabwe Air Freight</title>
    <meta name="description" content="@yield('meta_description', 'Premium air freight logistics from USA to Zimbabwe. Fast, reliable, and trustworthy shipping service for electronics, beauty products, and more.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('partials.navbar')

    @if (session('status'))
        <div class="container-site pt-4">
            <div class="rounded-2xl border border-emerald-100 bg-white px-5 py-4 text-emerald-800 shadow-sm">
                <i class="fa-solid fa-circle-check mr-2"></i>{{ session('status') }}
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <div class="whatsapp-float lg:hidden">
        <a href="{{ config('vipta.whatsapp_link') }}" target="_blank" rel="noopener" class="btn-circle" aria-label="Chat with Vipta Global on WhatsApp">
            <i class="fa-brands fa-whatsapp"></i>
        </a>
    </div>
</body>
</html>
