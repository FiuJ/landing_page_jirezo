@if($settings->show_portfolios && $portfolios->count() > 0)
<section id="portfolio" class="py-20 bg-white">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-center mb-12">Galeri Suasana</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($portfolios as $gallery)
                <div class="group relative overflow-hidden rounded-xl cursor-pointer">
                    <img src="{{ asset('storage/' . $gallery->image) }}" class="w-full h-64 object-cover transition transform group-hover:scale-110 duration-500">
                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                        <p class="text-white font-bold">{{ $gallery->title }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif