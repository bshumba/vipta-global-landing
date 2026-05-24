<nav class="site-nav sticky top-0 z-50">
    <div class="container-site">
        <div class="flex min-h-[86px] items-center justify-between gap-4">
            <a class="logo-lockup logo-lockup--nav shrink-0" href="{{ route('home') }}" aria-label="{{ config('vipta.brand_name') }} home">
                <img src="{{ asset('img/logo.png') }}" alt="{{ config('vipta.brand_name') }}">
            </a>

            <button type="button" class="nav-toggle lg:hidden" data-nav-toggle aria-controls="site-menu" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <i class="fa-solid fa-bars"></i>
            </button>

            <div id="site-menu" class="site-menu hidden lg:flex">
                <div class="nav-links">
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                    <a class="nav-link" href="{{ route('about') }}">About Us</a>
                    <a class="nav-link" href="{{ route('home') }}#rates">Shipping Rates</a>
                    <a class="nav-link" href="{{ route('restricted') }}">Restricted Items</a>
                    <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                </div>

                <a href="{{ config('vipta.whatsapp_link') }}" target="_blank" rel="noopener" class="btn-whatsapp hidden lg:inline-flex">
                    <i class="fa-brands fa-whatsapp"></i> Chat with us
                </a>
            </div>
        </div>
    </div>
</nav>
