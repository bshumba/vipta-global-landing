@extends('layouts.app')

@section('title', 'Restricted & Prohibited Items | ' . config('vipta.brand_name'))

@section('content')
@include('partials.page-hero', [
    'title' => 'Shipping Guidelines',
    'subtitle' => 'To ensure the safety of our crew and compliance with international laws, please review our list of restricted and prohibited items.',
])

@php
    $items = collect(config('vipta.restricted_items'));
    $prohibited = $items->where('category', 'prohibited');
    $restricted = $items->where('category', 'restricted');
@endphp

<section class="section-padding bg-white">
    <div class="container-site">
        <div class="grid gap-8 lg:grid-cols-2">
            <article class="guideline-card border-red-500">
                <h2 class="text-3xl font-bold text-red-600"><i class="fa-solid fa-ban mr-2"></i> Prohibited Items</h2>
                <p class="mt-4 text-sm font-bold uppercase text-slate-500">These items cannot be shipped under any circumstances:</p>
                <div class="mt-8 space-y-6">
                    @foreach ($prohibited as $item)
                        <div class="flex items-center gap-4">
                            <i class="fa-solid {{ $item['icon'] }} text-xl text-red-600"></i>
                            <div>
                                <h3 class="font-bold">{{ $item['name'] }}</h3>
                                <p class="text-sm leading-6 text-slate-500">{{ $item['reason'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </article>

            <article class="guideline-card border-amber-400">
                <h2 class="text-3xl font-bold text-amber-500"><i class="fa-solid fa-triangle-exclamation mr-2"></i> Restricted Items</h2>
                <p class="mt-4 text-sm font-bold uppercase text-slate-500">These items require prior notification or special handling:</p>
                <div class="mt-8 space-y-6">
                    @foreach ($restricted as $item)
                        <div class="flex items-center gap-4">
                            <i class="fa-solid {{ $item['icon'] }} text-xl text-amber-500"></i>
                            <div>
                                <h3 class="font-bold">{{ $item['name'] }}</h3>
                                <p class="text-sm leading-6 text-slate-500">{{ $item['reason'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-8 rounded-xl bg-amber-100/60 p-4 text-sm leading-6">
                    <strong>Note:</strong> Some electronics and liquids require specific documentation. Please chat with us on WhatsApp before shipping.
                </div>
            </article>
        </div>

        <div class="mt-14 text-center">
            <h3 class="mb-6 text-2xl font-bold">Unsure about an item?</h3>
            <a href="{{ config('vipta.whatsapp_link') }}" class="btn-whatsapp text-lg">
                <i class="fa-brands fa-whatsapp"></i> Ask us on WhatsApp
            </a>
        </div>
    </div>
</section>
@endsection
