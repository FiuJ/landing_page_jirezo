@if($settings->show_contact)
<section id="contact" class="py-20 bg-gray-900 text-white">
    <div class="container mx-auto px-6 text-center max-w-2xl">
        <h2 class="text-3xl font-bold mb-6">Mari Berkunjung</h2>
        <p class="text-gray-400 mb-8">{{ $settings->address }}</p>
        
        <div class="flex flex-col md:flex-row justify-center gap-4">
            <a href="https://wa.me/{{ $settings->whatsapp_number }}" target="_blank" class="px-8 py-3 bg-green-600 hover:bg-green-700 rounded-full font-bold transition flex items-center justify-center gap-2">
                WhatsApp Kami
            </a>
            <a href="mailto:{{ $settings->email_address }}" class="px-8 py-3 bg-white text-gray-900 hover:bg-gray-100 rounded-full font-bold transition">
                Kirim Email
            </a>
        </div>

        @if($settings->google_maps_embed)
            <div class="mt-12 rounded-xl overflow-hidden shadow-lg h-64 grayscale hover:grayscale-0 transition duration-500">
                {!! $settings->google_maps_embed !!}
            </div>
        @endif
    </div>
</section>
@endif