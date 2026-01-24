@if($settings->show_services)
<section id="menu" class="py-20 bg-gray-50">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <span class="text-amber-600 font-bold uppercase tracking-wide text-sm">Menu Favorit</span>
            <h2 class="text-3xl font-bold mt-2 text-gray-900">Pilihan Rasa Terbaik</h2>
        </div>

        @foreach($categories as $category)
            @if($category->services->count() > 0)
                <div class="mb-12">
                    <div class="flex items-center gap-4 mb-6">
                        @if($category->show_image && $category->image)
                            <img src="{{ asset('storage/'.$category->image) }}" class="w-12 h-12 rounded-full object-cover">
                        @endif
                        <h3 class="text-2xl font-bold text-gray-800 border-l-4 border-amber-500 pl-4">
                            {{ $category->name }}
                        </h3>
                    </div>

                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($category->services as $menu)
                            <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition border border-gray-100 flex gap-4">
                                <div class="shrink-0">
                                    @if($menu->icon)
                                        <img src="{{ asset('storage/' . $menu->icon) }}" class="w-20 h-20 rounded-lg object-cover bg-gray-100">
                                    @else
                                        <div class="w-20 h-20 rounded-lg bg-gray-200 flex items-center justify-center text-gray-400 text-xs">No Img</div>
                                    @endif
                                </div>
                                <div class="flex-grow">
                                    <div class="flex justify-between items-start">
                                        <h4 class="font-bold text-gray-900 text-lg">{{ $menu->title }}</h4>
                                        <span class="text-amber-600 font-bold">
                                            {{ number_format($menu->price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <p class="text-gray-500 text-sm mt-1 line-clamp-2">{{ $menu->short_description }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</section>
@endif