<footer>
    <div class="container-site">
        <div class="grid gap-10 py-20 lg:grid-cols-[1.4fr_.8fr_.8fr_1fr]">
            <div>
                <a class="logo-lockup logo-lockup--footer" href="{{ route('home') }}" aria-label="{{ config('vipta.brand_name') }} home">
                    <img src="{{ asset('img/logo.png') }}" alt="{{ config('vipta.brand_name') }}">
                </a>
                <p class="mt-3 max-w-sm text-sm leading-6 text-white/70">
                    Your premier logistics partner bridging the gap between the USA and Zimbabwe. We specialize in fast, secure, and transparent air freight services.
                </p>
                <div class="mt-7 flex gap-4 text-xl">
                    <a href="#" class="text-white/50 transition hover:text-white" aria-label="Facebook"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#" class="text-white/50 transition hover:text-white" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="{{ config('vipta.whatsapp_link') }}" class="text-white/50 transition hover:text-white" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>

            <div>
                <h5>Quick Links</h5>
                <div class="space-y-3">
                    <a href="{{ route('home') }}" class="footer-link">Home</a>
                    <a href="{{ route('about') }}" class="footer-link">About Us</a>
                    <a href="{{ route('home') }}#rates" class="footer-link">Shipping Rates</a>
                    <a href="{{ route('home') }}#how-it-works" class="footer-link">How It Works</a>
                    <a href="{{ route('restricted') }}" class="footer-link">Restricted Items</a>
                </div>
            </div>

            <div>
                <h5>Support</h5>
                <div class="space-y-3">
                    <a href="{{ route('faqs') }}" class="footer-link">FAQs</a>
                    <a href="{{ route('contact') }}" class="footer-link">Contact Us</a>
                    <a href="{{ route('testimonials') }}" class="footer-link">Testimonials</a>
                    <a href="#" class="footer-link">Privacy Policy</a>
                </div>
            </div>

            <div>
                <h5>Contact Info</h5>
                <p class="mb-4 text-sm leading-6 text-white/70">
                    <i class="fa-solid fa-location-dot mr-2 text-emerald-100"></i> USA Warehouse: {{ config('vipta.warehouse_address') }}
                </p>
                <p class="mb-4 text-sm">
                    <a href="{{ config('vipta.whatsapp_link') }}" class="text-white no-underline">
                        <i class="fa-brands fa-whatsapp mr-2 text-[#25d366]"></i>{{ config('vipta.whatsapp_number') }}
                    </a>
                </p>
                <p class="text-sm text-white/70">
                    <i class="fa-solid fa-envelope mr-2"></i>{{ config('vipta.email') }}
                </p>
            </div>
        </div>

        <div class="grid gap-3 border-t border-white/10 py-8 text-sm text-white/70 md:grid-cols-2">
            <p>&copy; {{ now()->year }} {{ config('vipta.brand_name') }}. All Rights Reserved.</p>
            <p class="md:text-right">Designed for Trust and Reliability.</p>
        </div>
    </div>
</footer>
