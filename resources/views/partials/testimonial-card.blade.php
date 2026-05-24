<article class="premium-card">
    <div class="mb-4 text-amber-400">
        @for ($i = 1; $i <= 5; $i++)
            <i class="{{ $i <= $testimonial['rating'] ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
        @endfor
    </div>
    <p class="mb-6 italic leading-7 text-slate-700">"{{ $testimonial['content'] }}"</p>
    <div class="flex items-center gap-4">
        <div class="grid h-[50px] w-[50px] place-items-center rounded-full bg-emerald-100">
            <span class="font-bold text-emerald-800">{{ substr($testimonial['author'], 0, 1) }}</span>
        </div>
        <div>
            <h3 class="font-bold">{{ $testimonial['author'] }}</h3>
            <p class="text-sm text-slate-500">{{ $testimonial['location'] }}</p>
        </div>
    </div>
</article>
