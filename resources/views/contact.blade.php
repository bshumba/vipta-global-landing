@extends('layouts.app')

@section('title', 'Contact Us | ' . config('vipta.brand_name'))

@section('content')
@include('partials.page-hero', [
    'title' => 'Get in Touch',
    'subtitle' => 'Have questions about your shipment? Our team is here to help you move your goods safely and quickly.',
])

<section class="section-padding bg-white">
    <div class="container-site">
        <div class="grid gap-12 lg:grid-cols-[.85fr_1.15fr]">
            <div>
                <h2 class="text-4xl font-extrabold md:text-5xl">Contact Information</h2>
                <p class="mt-5 leading-7 text-slate-500">Whether you are shipping a personal smartphone or inventory for your business, we are ready to assist you.</p>

                <div class="mt-10 space-y-8">
                    @foreach ([
                        ['icon' => 'fa-brands fa-whatsapp', 'title' => 'WhatsApp Support', 'copy' => 'Direct chat for quick quotes and updates.', 'link' => config('vipta.whatsapp_link'), 'label' => config('vipta.whatsapp_number')],
                        ['icon' => 'fa-solid fa-location-dot', 'title' => 'USA Warehouse Address', 'copy' => 'Use this address for all your US online orders:', 'label' => 'Vipta Global, ' . config('vipta.warehouse_address')],
                        ['icon' => 'fa-solid fa-envelope', 'title' => 'Email Inquiry', 'copy' => 'For business partnerships and large quotes.', 'link' => 'mailto:' . config('vipta.email'), 'label' => config('vipta.email')],
                    ] as $item)
                        <div class="flex items-start gap-5">
                            <div class="icon-box shrink-0"><i class="{{ $item['icon'] }}"></i></div>
                            <div>
                                <h3 class="text-xl font-bold">{{ $item['title'] }}</h3>
                                <p class="mt-1 text-slate-500">{{ $item['copy'] }}</p>
                                @if (!empty($item['link']))
                                    <a href="{{ $item['link'] }}" class="mt-2 inline-block text-lg font-bold text-emerald-700">{{ $item['label'] }} <i class="fa-solid fa-arrow-right ml-1 text-sm"></i></a>
                                @else
                                    <p class="mt-2 font-bold text-slate-900">{{ $item['label'] }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="premium-card overflow-hidden p-0 shadow-sm">
                <div class="flex h-full min-h-[520px] flex-col items-center justify-center bg-cream p-8 text-center md:p-12">
                    <div class="icon-box mb-6 h-[100px] w-[100px] text-5xl"><i class="fa-solid fa-paper-plane"></i></div>
                    <h3 class="text-3xl font-bold">Ready to Ship?</h3>
                    <p class="mt-4 max-w-xl leading-7 text-slate-500">The fastest way to get a quote is via WhatsApp. Our team monitors messages to ensure you get moving immediately.</p>
                    <a href="{{ config('vipta.whatsapp_link') }}" class="btn-whatsapp mt-7 text-lg">
                        <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp Now
                    </a>
                    <div class="mt-10">
                        <h4 class="text-sm font-bold uppercase text-slate-400">Other Actions</h4>
                        <div class="mt-4 flex flex-wrap justify-center gap-3">
                            <a href="{{ route('request-quote') }}" class="btn-soft-emerald">Request Formal Quote</a>
                            <a href="{{ route('submit-packing-list') }}" class="btn-outline-dark">Submit Packing List</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-cream text-center">
    <div class="container-site">
        <div class="mx-auto max-w-2xl">
            <h2 class="text-4xl font-bold">Common Questions</h2>
            <p class="mt-4 leading-7 text-slate-500">Check our FAQs for immediate answers regarding restricted items, shipping times, and pricing.</p>
            <a href="{{ route('home') }}#faq" class="btn-outline-emerald mt-8">View All FAQs</a>
        </div>
    </div>
</section>
@endsection
