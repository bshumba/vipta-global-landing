@extends('layouts.app')

@section('title', 'Request a Shipping Quote | ' . config('vipta.brand_name'))

@section('content')
@include('partials.page-hero', [
    'title' => 'Custom Shipping Quote',
    'subtitle' => 'Shipping something unique or in bulk? Fill out the form below and our team will provide a tailored rate for you.',
])

<section class="section-padding bg-white">
    <div class="container-site">
        <div class="mx-auto max-w-4xl">
            <div class="premium-card shadow-sm">
                <h2 class="mb-8 text-3xl font-bold">Inquiry Details</h2>
                <form action="{{ route('request-quote.submit') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid gap-6 md:grid-cols-2">
                        <label class="form-field">Full name<input name="full_name" class="form-control" required></label>
                        <label class="form-field">Email<input type="email" name="email" class="form-control" required></label>
                        <label class="form-field">Phone<input name="phone" class="form-control" required></label>
                        <label class="form-field">Estimated weight<input name="estimated_weight" class="form-control" placeholder="e.g. 5kg or 10lbs"></label>
                    </div>
                    <label class="form-field">Item description<textarea name="item_description" rows="4" class="form-control" placeholder="What are you shipping? e.g. 5x iPhones, 2x car parts" required></textarea></label>
                    <button type="submit" class="btn-emerald w-full justify-center py-4 font-bold">Request Quote</button>
                </form>
            </div>
            <p class="mt-10 text-center text-slate-500">Prefer to talk? <a href="{{ config('vipta.whatsapp_link') }}" class="font-bold text-emerald-700"><i class="fa-brands fa-whatsapp mr-1"></i> Message us on WhatsApp</a></p>
        </div>
    </div>
</section>
@endsection
