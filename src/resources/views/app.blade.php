<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        @php
            $ogTitle = config('app.name', 'Laravel');
            $ogDescription = null;
            $ogImage = url('/img/og-image.png');

            if (request()->routeIs('web.mlb') || request()->routeIs('web.mlb.roster')) {
                $ogTitle = 'MLB観戦カード';
                $ogDescription = 'Dodgers・Padresの試合をリアルタイムで観戦できる個人用アプリ。現在の投手・打者をパワプロ風カードで確認できます。';
                $ogImage = url('/img/og-image.png');
            }
        @endphp

        <title inertia>{{ $ogTitle }}</title>
        @if ($ogDescription)
            <meta name="description" content="{{ $ogDescription }}">
        @endif

        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ $ogTitle }}">
        @if ($ogDescription)
            <meta property="og:description" content="{{ $ogDescription }}">
        @endif
        @if ($ogImage)
            <meta property="og:image" content="{{ $ogImage }}">
        @endif
        <meta property="og:url" content="{{ url()->current() }}">
        <meta name="twitter:card" content="{{ $ogImage ? 'summary_large_image' : 'summary' }}">
        <meta name="twitter:title" content="{{ $ogTitle }}">
        @if ($ogDescription)
            <meta name="twitter:description" content="{{ $ogDescription }}">
        @endif
        @if ($ogImage)
            <meta name="twitter:image" content="{{ $ogImage }}">
        @endif

        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="icon" href="/favicon-32x32.png" sizes="32x32" type="image/png">
        <link rel="icon" href="/favicon-16x16.png" sizes="16x16" type="image/png">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @routes
        @viteReactRefresh
        @vite(['resources/js/app.tsx', "resources/js/Pages/{$page['component']}/index.tsx"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
