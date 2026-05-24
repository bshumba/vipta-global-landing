@extends('layouts.app')

@section('title', 'Customer Testimonials | ' . config('vipta.brand_name'))

@section('content')
@include('partials.page-hero', [
    'title' => 'Testimonials',
    'subtitle' => 'Real stories from our satisfied customers shipping electronics, beauty products, and car parts to Zimbabwe.',
])

<section class="section-padding bg-white">
    <div class="container-site">
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach (config('vipta.testimonials') as $testimonial)
                @include('partials.testimonial-card', ['testimonial' => $testimonial])
            @endforeach
        </div>
    </div>
</section>

<section class="section-padding bg-emerald-gradient text-center text-white">
    <div class="container-site">
        <h2 class="text-4xl font-extrabold md:text-5xl">Want to be our next success story?</h2>
        <p class="mx-auto mt-5 max-w-2xl text-xl text-white/75">Start your shipping journey today and experience the Vipta Global difference.</p>
        <a href="{{ config('vipta.whatsapp_link') }}" class="btn-light-emerald mt-10">
            <i class="fa-brands fa-whatsapp mr-2"></i> Ship via WhatsApp
        </a>
    </div>
</section>
@endsection
