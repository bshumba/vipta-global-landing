@extends('layouts.app')

@section('title', 'About Us | ' . config('vipta.brand_name'))

@section('content')
@include('partials.page-hero', [
    'title' => 'Our Mission',
    'subtitle' => 'Providing a premium, reliable, and transparent air freight bridge from the USA to Zimbabwe for shoppers and businesses alike.',
])

<section class="section-padding bg-white">
    <div class="container-site">
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <img src="{{ asset('img/warehouse.png') }}" alt="Our Operations" class="rounded-[1rem] shadow-2xl">
            <div>
                <h2 class="text-4xl font-extrabold md:text-5xl">Why Vipta Global?</h2>
                <p class="mt-6 leading-8 text-slate-500">Vipta Global was founded to solve the complexity of shipping from international stores to Zimbabwe. We realized that many people wanted to buy high-quality electronics, beauty products, and car parts from the USA but lacked a trustworthy shipping partner.</p>
                <div class="mt-8 grid gap-6 md:grid-cols-2">
                    @foreach ([
                        ['icon' => 'fa-shield-halved', 'title' => 'Secured Shipping', 'copy' => 'We treat every package as if it were our own, ensuring safe handling from MD to Harare.'],
                        ['icon' => 'fa-clock', 'title' => 'Fast Turnaround', 'copy' => 'Our weekly flights ensure your goods do not stay in the warehouse longer than necessary.'],
                        ['icon' => 'fa-hand-holding-dollar', 'title' => 'No Hidden Fees', 'copy' => 'What we quote is what you pay. We deal with the logistics so you do not have to worry.'],
                        ['icon' => 'fa-headset', 'title' => 'Human Support', 'copy' => 'A dedicated team ready to answer your questions on WhatsApp anytime.'],
                    ] as $item)
                        <div class="flex items-start gap-4">
                            <i class="fa-solid {{ $item['icon'] }} text-3xl text-emerald-600"></i>
                            <div>
                                <h3 class="font-bold">{{ $item['title'] }}</h3>
                                <p class="mt-2 text-sm leading-6 text-slate-500">{{ $item['copy'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-cream">
    <div class="container-site text-center">
        <h2 class="text-4xl font-bold">Our Values</h2>
        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach ([
                ['title' => 'Transparency', 'copy' => 'We provide clear tracking and pricing for every shipment.'],
                ['title' => 'Speed', 'copy' => 'Optimized routes and weekly flights mean your items arrive faster.'],
                ['title' => 'Care', 'copy' => 'Premium handling for sensitive electronics and luxury goods.'],
            ] as $value)
                <article class="premium-card">
                    <h3 class="text-2xl font-bold">{{ $value['title'] }}</h3>
                    <p class="mt-3 leading-7 text-slate-500">{{ $value['copy'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
