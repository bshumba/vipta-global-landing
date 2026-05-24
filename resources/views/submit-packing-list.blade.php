@extends('layouts.app')

@section('title', 'Submit Packing List | ' . config('vipta.brand_name'))

@section('content')
@include('partials.page-hero', [
    'title' => 'Submit Your Packing List',
    'subtitle' => 'Declare your items before they arrive at our warehouse to ensure faster processing and smoother customs clearance.',
])

<section class="section-padding bg-white">
    <div class="container-site">
        <div class="mx-auto max-w-4xl">
            <div class="premium-card shadow-sm">
                <div class="mb-8 flex items-center gap-4">
                    <div class="grid h-16 w-16 place-items-center rounded-full bg-emerald-50 text-2xl text-emerald-600">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                    <h2 class="text-3xl font-bold">Package Declaration</h2>
                </div>
                <p class="mb-8 text-sm leading-6 text-slate-500">Please provide a clear summary of what you are shipping and its estimated value in USD.</p>
                <form action="{{ route('submit-packing-list.submit') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid gap-6 md:grid-cols-2">
                        <label class="form-field">Full name<input name="full_name" class="form-control" required></label>
                        <label class="form-field">Tracking number<input name="tracking_number" class="form-control" placeholder="e.g. FedEx 123456789" required></label>
                        <label class="form-field">Phone<input name="phone" class="form-control" required></label>
                        <label class="form-field">WhatsApp number<input name="whatsapp_number" class="form-control"></label>
                    </div>
                    <label class="form-field">Items summary<textarea name="items_summary" rows="6" class="form-control" placeholder="List items and estimated values, e.g. 1x Laptop - $500, 3x Shoes - $100" required></textarea></label>
                    <button type="submit" class="btn-emerald w-full justify-center py-4 font-bold">Submit Packing List</button>
                </form>
            </div>

            <div class="mt-10 rounded-[1rem] border border-slate-100 bg-cream p-6">
                <h3 class="font-bold"><i class="fa-solid fa-lightbulb mr-2 text-amber-400"></i> Guidelines for Packing Lists:</h3>
                <ul class="mt-4 list-disc space-y-2 pl-6 text-sm leading-6 text-slate-500">
                    <li>Be specific: "Electronics" is vague; "1x Samsung S21 Ultra" is perfect.</li>
                    <li>Declare accurate values for insurance and customs purposes.</li>
                    <li>Submit one form per tracking number if possible.</li>
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection
