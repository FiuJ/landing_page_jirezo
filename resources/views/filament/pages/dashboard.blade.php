<x-filament-panels::page class="fi-dashboard-page">
    
    {{-- 
        SECTION 1: STYLE CSS KHUSUS
        Tujuannya: Menyembunyikan elemen bawaan Filament (Sidebar/Header)
        agar halaman ini terlihat seperti "Landing Page" atau "Portal".
    --}}
    <style>
        /* Sembunyikan Sidebar Kiri & Tombol Burger di Atas */
        .fi-sidebar,
        .fi-topbar nav,
        .fi-header {
            display: none !important;
        }

        /* Reset Margin agar konten berada di tengah layar penuh */
        @media (min-width: 1024px) {
            .fi-main {
                margin-inline-start: 0px !important;
                padding-left: 0px !important;
                max-width: 100% !important;
            }
            .fi-topbar {
                left: 0 !important;
            }
        }
        
        /* Background halaman agar sedikit abu-abu lembut */
        .fi-body {
            background-color: #f9fafb; /* Gray-50 */
        }
        .dark .fi-body {
            background-color: #111827; /* Gray-900 */
        }
    </style>

    {{-- SECTION 2: CONTAINER UTAMA --}}
    <div class="max-w-6xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        
        {{-- Header Judul --}}
        <div class="text-center mb-12">
            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight sm:text-4xl">
                Portal Manajemen Konten
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-lg text-gray-500 dark:text-gray-400">
                Silakan pilih kategori website yang ingin Anda kelola hari ini.
            </p>
        </div>

        {{-- Grid Kartu Kategori --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($categories as $category)
                <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl border border-gray-200 dark:border-gray-700 transition-all duration-300 transform hover:-translate-y-1 flex flex-col h-full overflow-hidden">
                    
                    {{-- BODY KARTU (Klik untuk Masuk) --}}
                    <div 
                        class="flex-grow p-8 flex flex-col items-center justify-center text-center cursor-pointer bg-gradient-to-br from-white to-gray-50 dark:from-gray-800 dark:to-gray-900"
                        wire:click="mountAction('selectCategory', { category_id: {{ $category->id }} })"
                    >
                        {{-- Icon Placeholder (Huruf Depan) --}}
                        <div class="w-16 h-16 mb-4 rounded-full bg-primary-100 dark:bg-primary-900 flex items-center justify-center text-primary-600 dark:text-primary-400 text-2xl font-bold shadow-inner">
                            {{ substr($category->name, 0, 1) }}
                        </div>

                        <h3 class="text-xl font-bold text-gray-900 dark:text-white group-hover:text-primary-600 transition-colors">
                            {{ $category->name }}
                        </h3>
                        
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 line-clamp-2">
                            {{ $category->description ?? 'Kelola konten untuk kategori ini.' }}
                        </p>
                    </div>

                    {{-- FOOTER KARTU (Tombol Aksi) --}}
                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900/50 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between">
                        
                        {{-- Kiri: Edit & Hapus --}}
                        <div class="flex items-center gap-2">
                            {{ ($this->editCategoryAction)(['record' => $category->id]) }}
                            {{ ($this->deleteCategoryAction)(['record' => $category->id]) }}
                        </div>

                        {{-- Kanan: Tombol Masuk --}}
                        <button 
                            wire:click="mountAction('selectCategory', { category_id: {{ $category->id }} })"
                            class="text-sm font-semibold text-primary-600 hover:text-primary-500 dark:text-primary-400 flex items-center gap-1 transition-colors"
                        >
                            Masuk <span aria-hidden="true">&rarr;</span>
                        </button>
                    </div>
                </div>
            @empty
                {{-- Tampilan Jika Belum Ada Kategori --}}
                <div class="col-span-full text-center py-12">
                    <div class="w-16 h-16 mx-auto bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-4">
                        <x-heroicon-o-folder-plus class="w-8 h-8 text-gray-400" />
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">Belum ada kategori</h3>
                    <p class="mt-1 text-gray-500 dark:text-gray-400">Mulailah dengan membuat kategori baru di bawah ini.</p>
                </div>
            @endforelse
        </div>

        {{-- Tombol Buat Kategori (Floating di Bawah) --}}
        <div class="mt-16 text-center">
            <div class="inline-block relative">
                {{ $this->createCategoryAction }}
                <p class="mt-2 text-sm text-gray-400 dark:text-gray-500">
                    Klik untuk menambah kategori website baru
                </p>
            </div>
        </div>

    </div>
</x-filament-panels::page>