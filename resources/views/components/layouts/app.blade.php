<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Dynamic Page Title --}}
    <title>@yield('title', 'Website')</title>

    {{-- Favicon (optional) --}}
    <link rel="icon" href="{{ asset('Images/favicon.ico') }}" type="image/x-icon">

    {{-- Preload any banner or hero image for better performance --}}
    <link rel="preload" href="{{ asset('Images/GST_bannerherosection.jpg') }}" as="image">

    {{-- Tailwind / Vite Styles --}}
    @vite('resources/css/app.css')

    {{-- Font Awesome Icons --}}
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        referrerpolicy="no-referrer"
    />

    {{-- Alpine.js (for interactivity like menu toggle) --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-gray-50 text-gray-900 antialiased flex flex-col min-h-screen">

    {{-- Header --}}
    @include('partials.header')

    {{-- Main Page Content --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('partials.footer')

    {{-- Optional Scripts Section (for page-specific JS) --}}
    @yield('scripts')

</body>
</html>
