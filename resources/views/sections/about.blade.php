@if($settings->show_about)
<section id="about" class="py-20 bg-white">
    <div class="container mx-auto px-6 flex flex-col md:flex-row items-center gap-12">
        <div class="md:w-1/2">
            @if($settings->about_image)
                <img src="{{ asset('storage/' . $settings->about_image) }}" class="rounded-2xl shadow-2xl w-full object-cover h-[400px]" alt="About Us">
            @endif
        </div>
        <div class="md:w-1/2">
            <span class="text-amber-600 font-bold uppercase tracking-wide text-sm">Cerita Kami</span>
            <h2 class="text-3xl font-bold mt-2 mb-6 text-gray-900">{{ $settings->about_title }}</h2>
            <div class="prose text-gray-600 leading-relaxed">
                {!! $settings->about_description !!}
            </div>
        </div>
    </div>
</section>
@endif