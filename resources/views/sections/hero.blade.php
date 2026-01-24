<section id="home" class="relative h-screen flex items-center justify-center text-center text-white bg-cover bg-center" 
         style="background-image: linear-gradient(to bottom, rgba(0,0,0,0.5), {{ $settings->hero_bg_gradient_end ?? '#000' }}), url('{{ asset('storage/' . $settings->hero_image) }}');">
    <div class="container px-6 relative z-10">
        <h1 class="text-4xl md:text-6xl font-bold mb-4 leading-tight">
            {{ $settings->hero_title }}
        </h1>
        <p class="text-lg md:text-xl mb-8 text-gray-200 max-w-2xl mx-auto">
            {{ $settings->hero_description }}
        </p>
        <a href="{{ $settings->hero_cta_link ?? '#menu' }}" class="px-8 py-3 bg-amber-600 hover:bg-amber-700 rounded-full font-semibold transition shadow-lg transform hover:scale-105">
            {{ $settings->hero_cta_text }}
        </a>
    </div>
</section>