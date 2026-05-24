@extends('layouts.app')

@section('title', 'Thank You | ' . config('vipta.brand_name'))

@section('content')
<section class="section-padding bg-white text-center">
    <div class="container-site">
        <div class="mx-auto max-w-2xl">
            <div class="mx-auto mb-10 grid h-[120px] w-[120px] place-items-center rounded-[1rem] bg-emerald-100 text-6xl text-emerald-800 shadow-sm">
                <i class="fa-solid fa-check"></i>
            </div>
            <h1 class="text-5xl font-extrabold leading-tight md:text-7xl">Submission Successful!</h1>
            <p class="mt-6 text-xl leading-8 text-slate-500">Your details have been recorded. Our team is already on it and will contact you shortly to confirm the next steps.</p>

            <div class="mt-10 rounded-[1rem] border border-slate-200 bg-slate-50 p-6 text-left shadow-sm">
                <h2 class="mb-4 font-bold"><i class="fa-solid fa-info-circle mr-2 text-emerald-800"></i> What happens next?</h2>
                <ol class="list-decimal space-y-2 pl-5 text-sm leading-6 text-slate-500">
                    <li><strong>Review:</strong> An agent will review your submission details.</li>
                    <li><strong>Confirmation:</strong> You will receive a WhatsApp message or email from us.</li>
                    <li><strong>Process:</strong> We will process your shipment or quote request immediately.</li>
                </ol>
            </div>

            <div class="mt-10 flex flex-wrap justify-center gap-4">
                <a href="{{ route('home') }}" class="btn-emerald">Return to Home</a>
                <a href="{{ config('vipta.whatsapp_link') }}" class="btn-outline-dark"><i class="fa-brands fa-whatsapp mr-2"></i> Message Support</a>
            </div>
        </div>
    </div>
</section>
@endsection
