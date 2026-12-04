<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Truckside — {{ __('app.application_title') }}</title>
    <link rel="icon" href="/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Rethink+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Inter','sans-serif'], display: ['Rethink Sans','Inter','sans-serif'] }, colors: {
                brand:  { DEFAULT: '#6AE2AE', 600: '#3FBF8B' },
                navy:   '#0C2B25',
                'navy-dark': '#0E1821',
                'brand-gray': '#4A5D58',
            } } }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
    @livewireStyles
</head>
<body class="min-h-full bg-navy-dark text-white antialiased">
    <header class="border-b border-white/10 bg-black/40">
        <div class="mx-auto flex max-w-3xl items-center justify-between px-4 py-4">
            <img src="{{ asset('images/brand/logo-white.png') }}" alt="Truckside" class="h-8 w-auto">
            <span class="hidden text-xs uppercase tracking-widest text-white/50 sm:inline">10-4. You're covered.</span>
        </div>
    </header>

    <main class="mx-auto max-w-3xl px-4 py-8">
        {{ $slot }}
    </main>

    <footer class="mx-auto max-w-3xl px-4 py-8 text-center text-xs text-white/40">
        {{ config('truckside.agency_phone') }} · {{ config('truckside.agency_email') }} · {{ config('truckside.agency_address') }}
    </footer>

    @livewireScripts
</body>
</html>
