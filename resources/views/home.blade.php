@extends('layouts.app')

@section('title', 'USA to Zimbabwe Air Freight | ' . config('vipta.brand_name'))

@section('content')
<section id="home" class="hero-section">
    <div class="container-site hero-content text-white">
        <div class="hero-grid">
            <div class="hero-copy">
                <div class="hero-badge uppercase">
                    <i class="fa-solid fa-plane-up mr-2 text-amber-300"></i> Premier Air Freight Service
                </div>
                <h1 class="mt-5 text-5xl font-extrabold leading-tight md:text-7xl">
                    Your Reliable Link from <span class="brand-gold">USA</span> to <span class="brand-gold">Zimbabwe</span>
                </h1>
                <p class="mt-6 max-w-2xl text-xl leading-8 text-white/90">
                    Experience seamless air freight for your electronics, beauty products, and essentials. Fast, secure, and delivered with trust.
                </p>
                <div class="mt-10 flex flex-wrap gap-4">
                    <a href="{{ config('vipta.whatsapp_link') }}" class="btn-whatsapp text-lg">
                        <i class="fa-brands fa-whatsapp"></i> Ship with us now
                    </a>
                    <a href="#rates" class="btn-outline-light">View Shipping Rates</a>
                </div>
                <div class="mt-10 flex flex-wrap items-center gap-6 text-white/75">
                    <div><i class="fa-solid fa-check-circle mr-2 text-amber-300"></i> Weekly Flights</div>
                    <div><i class="fa-solid fa-check-circle mr-2 text-amber-300"></i> Real-time Support</div>
                    <div><i class="fa-solid fa-check-circle mr-2 text-amber-300"></i> Secure Handling</div>
                </div>
            </div>

            <div class="hero-visual" aria-hidden="true">
                <img src="{{ asset('img/warehouse.png') }}" alt="">
            </div>
        </div>
    </div>
</section>

<section id="how-it-works" class="section-padding bg-white">
    <div class="container-site">
        <div class="section-heading">
            <h2>How It Works</h2>
            <div class="divider"></div>
            <p>Shipping with us is as easy as 1-2-3</p>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach ([
                ['number' => '01', 'icon' => 'fa-shopping-cart', 'title' => 'Shop & Ship', 'copy' => 'Buy from any US store and send your items to our dedicated Maryland warehouse address.'],
                ['number' => '02', 'icon' => 'fa-boxes-packing', 'title' => 'We Process', 'copy' => 'We receive, inspect, and consolidate your items for the next available weekly flight to Zimbabwe.'],
                ['number' => '03', 'icon' => 'fa-truck-ramp-box', 'title' => 'Collect in Zim', 'copy' => 'Pick up your goods safely at our Harare collection point. We handle all logistics and customs updates.'],
            ] as $step)
                <article class="premium-card relative text-center">
                    <div class="step-number">{{ $step['number'] }}</div>
                    <div class="icon-box mx-auto"><i class="fa-solid {{ $step['icon'] }}"></i></div>
                    <h3 class="text-2xl font-bold">{{ $step['title'] }}</h3>
                    <p class="mt-3 leading-7 text-slate-500">{{ $step['copy'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section id="services" class="section-padding bg-cream">
    <div class="container-site">
        <div class="section-heading">
            <h2>Our Services</h2>
            <p>Tailored logistics solutions for every shipping need</p>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach (config('vipta.services') as $service)
                <article class="premium-card text-center">
                    <div class="icon-box mx-auto"><i class="fa-solid {{ $service['icon'] }}"></i></div>
                    <h3 class="text-2xl font-bold">{{ $service['title'] }}</h3>
                    <p class="mt-3 leading-7 text-slate-500">{{ $service['description'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section id="rates" class="section-padding bg-white">
    <div class="container-site">
        <div class="grid items-center gap-12 lg:grid-cols-[.9fr_1.1fr]">
            <div>
                <h2 class="text-4xl font-extrabold leading-tight md:text-5xl">Transparent <br><span class="text-emerald-700">Shipping Rates</span></h2>
                <p class="mt-5 leading-7 text-slate-500">No hidden fees. We believe in clear, upfront pricing to help you plan your imports effectively.</p>
                <div class="pricing-table-home mt-7 bg-white">
                    <table class="w-full text-left">
                        <thead>
                            <tr>
                                <th>Item Category</th>
                                <th>Rate (Per Unit/kg)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (config('vipta.rates') as $rate)
                                <tr>
                                    <td>{{ $rate['item'] }}</td>
                                    <td class="font-bold text-emerald-800">{{ $rate['rate'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="mt-6 text-sm text-slate-500"><i class="fa-solid fa-info-circle mr-2"></i> Rates are subject to item value and dimensions. Contact us for a precise quote.</p>
                <a href="{{ route('request-quote') }}" class="btn-emerald mt-6">Request Detailed Quote</a>
            </div>
            <img src="{{ asset('img/warehouse.png') }}" alt="Premium Warehouse Operations" class="rounded-[1rem] shadow-2xl">
        </div>
    </div>
</section>

<section class="section-padding bg-cream">
    <div class="container-site">
        <div class="section-heading">
            <h2 class="text-4xl md:text-5xl">Items We Ship Frequently</h2>
            <p>Specialized handling for high-value and sensitive products</p>
        </div>
        <div class="mt-12 grid grid-cols-2 gap-6 md:grid-cols-4">
            @foreach (config('vipta.categories') as $category)
                <div class="text-center">
                    <div class="icon-box mx-auto text-3xl"><i class="fa-solid {{ $category['icon'] }}"></i></div>
                    <h3 class="font-bold">{{ $category['name'] }}</h3>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="testimonials" class="section-padding bg-white">
    <div class="container-site">
        <div class="section-heading">
            <h2 class="text-4xl md:text-5xl">What Our Customers Say</h2>
            <p>Join hundreds of happy shippers across Zimbabwe</p>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach (config('vipta.testimonials') as $testimonial)
                @include('partials.testimonial-card', ['testimonial' => $testimonial])
            @endforeach
        </div>
        <div class="mt-12 text-center">
            <a href="{{ route('testimonials') }}" class="btn-outline-emerald">Read All Customer Stories</a>
        </div>
    </div>
</section>

<section id="faq" class="section-padding bg-white">
    <div class="container-site">
        <div class="mx-auto max-w-4xl">
            <div class="section-heading">
                <h2 class="text-4xl md:text-5xl">Frequently Asked Questions</h2>
                <p>Everything you need to know about shipping with Vipta Global</p>
            </div>
            <div class="mt-10 space-y-4" data-accordion>
                @foreach (config('vipta.faqs') as $faq)
                    @include('partials.faq-item', ['faq' => $faq])
                @endforeach
            </div>
            <div class="mt-12 text-center">
                <p class="mb-6 text-slate-500">Still have questions? We are a message away.</p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="{{ config('vipta.whatsapp_link') }}" class="btn-emerald">Ask on WhatsApp</a>
                    <a href="{{ route('faqs') }}" class="btn-outline-emerald">View Full FAQ Page</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-emerald-gradient text-center text-white">
    <div class="container-site">
        <h2 class="text-5xl font-extrabold leading-tight md:text-6xl">Ready to get your items moving?</h2>
        <p class="mx-auto mt-6 max-w-2xl text-xl text-white/75">Join hundreds of satisfied customers shipping with Vipta Global every week.</p>
        <a href="{{ config('vipta.whatsapp_link') }}" class="btn-light-emerald mt-10">
            <i class="fa-brands fa-whatsapp mr-2"></i> Start Shipping via WhatsApp
        </a>
    </div>
</section>
@endsection
