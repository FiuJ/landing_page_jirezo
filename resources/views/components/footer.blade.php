<footer class="bg-gray-900 text-white py-12 border-t border-gray-800">
    <div class="container mx-auto px-6 grid md:grid-cols-3 gap-8">
        <div>
            <h3 class="text-xl font-bold mb-4">{{ $settings->site_name }}</h3>
            <p class="text-gray-400 text-sm mb-4">{{ $settings->address }}</p>
            <p class="text-gray-400 text-sm">WA: {{ $settings->whatsapp_number }}</p>
            <p class="text-gray-400 text-sm">Email: {{ $settings->email_address }}</p>
        </div>
        <div>
            <h3 class="text-lg font-bold mb-4">Navigasi</h3>
            <ul class="space-y-2 text-gray-400 text-sm">
                <li><a href="#home" class="hover:text-white">Beranda</a></li>
                <li><a href="#menu" class="hover:text-white">Menu Kami</a></li>
            </ul>
        </div>
        <div class="text-right">
            <p class="text-gray-500 text-xs mt-10">&copy; {{ date('Y') }} {{ $settings->site_name }}. All rights reserved.</p>
        </div>
    </div>
</footer>