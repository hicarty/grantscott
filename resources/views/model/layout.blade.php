@php
    $navItems = [route('model.home') => 'Home'];
    foreach (config('portfolio.categories') as $slug => $category) {
        $navItems[route('model.category', $slug)] = $category['nav'];
    }
    $navItems[route('model.clients')] = 'Clients';
    $navItems[route('model.about')] = 'About';
    $navItems[route('model.contact')] = 'Contact';
@endphp
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#ffffff">
        <title>{{ $title }}</title>
        <meta name="description" content="{{ config('portfolio.description') }}">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap">
        <link rel="stylesheet" href="{{ URL::to('css/model.css') }}">
    </head>
    <body class="mp">
        <header class="mp-header">
            <div class="mp-header__bar">
                <a class="mp-brand" href="{{ route('model.home') }}">
                    <span class="mp-brand__name">{{ config('portfolio.name') }}</span>
                    <span class="mp-brand__role">{{ config('portfolio.role') }}</span>
                </a>
                <button type="button" class="mp-header__toggle" aria-expanded="false" aria-controls="mobile-menu">Menu</button>
            </div>
            <nav id="mobile-menu" class="mp-header__menu" aria-label="Main" hidden>
                @include('model.partials._nav', ['navItems' => $navItems])
            </nav>
        </header>

        <aside class="mp-sidebar">
            <div class="mp-sidebar__top">
                <a class="mp-brand mp-brand--large" href="{{ route('model.home') }}">
                    <span class="mp-brand__name">{!! str_replace(' ', '<br>', e(config('portfolio.name'))) !!}</span>
                    <span class="mp-brand__role">{{ config('portfolio.role') }}</span>
                </a>
                <nav aria-label="Main">
                    @include('model.partials._nav', ['navItems' => $navItems])
                </nav>
                <p class="mp-muted mp-sidebar__tagline">{{ config('portfolio.tagline') }}</p>
            </div>
            <p class="mp-muted mp-sidebar__copyright">&copy; {{ date('Y') }} {{ config('portfolio.name') }}. All images copyright of their respective brands and photographers.</p>
        </aside>

        <main class="mp-main">
            @yield('content')
        </main>

        <script>
            (function () {
                var toggle = document.querySelector('.mp-header__toggle');
                var menu = document.getElementById('mobile-menu');
                toggle.addEventListener('click', function () {
                    var open = toggle.getAttribute('aria-expanded') !== 'true';
                    toggle.setAttribute('aria-expanded', open);
                    toggle.textContent = open ? 'Close' : 'Menu';
                    menu.hidden = !open;
                });
            })();
        </script>
    </body>
</html>
