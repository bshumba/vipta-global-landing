@extends('layouts.app')

@section('title', 'Frequently Asked Questions | ' . config('vipta.brand_name'))

@section('content')
@include('partials.page-hero', [
    'title' => 'FAQs',
    'subtitle' => 'Answers to everything you need to know about shipping from the USA to Zimbabwe with Vipta Global.',
])

<section class="section-padding bg-white">
    <div class="container-site">
        <div class="mx-auto max-w-4xl space-y-4" data-accordion>
            @foreach (config('vipta.faqs') as $faq)
                @include('partials.faq-item', ['faq' => $faq])
            @endforeach
        </div>
    </div>
</section>

<section class="section-padding bg-cream text-center">
    <div class="container-site">
        <h2 class="text-4xl font-bold">Still have questions?</h2>
        <p class="mt-4 text-slate-500">Our support team is available weekly to handle your logistics inquiries.</p>
        <a href="{{ route('contact') }}" class="btn-emerald mt-8">Contact Support</a>
    </div>
</section>
@endsection
