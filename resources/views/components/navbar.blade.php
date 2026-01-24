<nav 
    class="fixed top-0 left-0 w-full z-50 h-20 transition-all duration-300 bg-white/90 backdrop-blur-md border-b border-gray-200/60 shadow-sm" 
    x-data="{ open: false, scrolled: false }"
    @scroll.window="scrolled = window.scrollY > 10"
    :class="{ 'bg-white/95 backdrop-blur-lg shadow-lg border-gray-300/70': scrolled }"
>
    <div class="container mx-auto px-4 sm:px-6 h-full">
        <div class="flex justify-between items-center h-full">
            <!-- Logo -->
            <a href="#home" class="flex items-center gap-3 group">
                @if($settings->site_logo)
                    <div class="relative overflow-hidden rounded-xl p-1 bg-gradient-to-br from-amber-50 to-orange-50 group-hover:from-amber-100 group-hover:to-orange-100 transition duration-300">
                        <img 
                            src="{{ asset('storage/' . $settings->site_logo) }}" 
                            class="h-12 w-auto transition-transform duration-300 group-hover:scale-105" 
                            alt="{{ $settings->site_name }}"
                        >
                    </div>
                @endif
                <span class="text-2xl font-bold bg-gradient-to-r from-amber-700 to-orange-700 bg-clip-text text-transparent group-hover:from-amber-600 group-hover:to-orange-600 transition duration-300">
                    {{ $settings->site_name }}
                </span>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden lg:flex items-center gap-10">
                <div class="flex gap-8">
                    <a href="#home" class="nav-link group">
                        <span class="nav-text">Beranda</span>
                        <span class="nav-underline"></span>
                    </a>
                    <a href="#about" class="nav-link group">
                        <span class="nav-text">Tentang</span>
                        <span class="nav-underline"></span>
                    </a>
                    <a href="#menu" class="nav-link group">
                        <span class="nav-text">Menu</span>
                        <span class="nav-underline"></span>
                    </a>
                    <a href="#portfolio" class="nav-link group">
                        <span class="nav-text">Galeri</span>
                        <span class="nav-underline"></span>
                    </a>
                </div>
                
                <a href="#contact" class="cta-button group">
                    <span class="relative z-10">Hubungi Kami</span>
                    <span class="cta-button-bg"></span>
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button 
                @click="open = !open" 
                class="lg:hidden relative w-10 h-10 flex flex-col justify-center items-center rounded-lg hover:bg-amber-50 transition duration-300 focus:outline-none focus:ring-2 focus:ring-amber-500/30"
                :class="{ 'bg-amber-50': open }"
                aria-label="Toggle menu"
            >
                <span 
                    class="absolute w-6 h-0.5 bg-gray-700 transition-all duration-300"
                    :class="open ? 'rotate-45' : '-translate-y-2'"
                ></span>
                <span 
                    class="absolute w-6 h-0.5 bg-gray-700 transition-all duration-300"
                    :class="open ? 'opacity-0' : 'opacity-100'"
                ></span>
                <span 
                    class="absolute w-6 h-0.5 bg-gray-700 transition-all duration-300"
                    :class="open ? '-rotate-45' : 'translate-y-2'"
                ></span>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div 
        x-show="open" 
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4"
        @click.away="open = false" 
        class="lg:hidden absolute top-full left-0 w-full bg-white/95 backdrop-blur-xl border-b border-gray-200 shadow-xl"
    >
        <div class="flex flex-col p-6 gap-1">
            <a 
                href="#home" 
                @click="open = false" 
                class="mobile-nav-link group"
            >
                <span class="mobile-nav-icon">🏠</span>
                <span>Beranda</span>
            </a>
            <a 
                href="#about" 
                @click="open = false" 
                class="mobile-nav-link group"
            >
                <span class="mobile-nav-icon">ℹ️</span>
                <span>Tentang</span>
            </a>
            <a 
                href="#menu" 
                @click="open = false" 
                class="mobile-nav-link group"
            >
                <span class="mobile-nav-icon">📋</span>
                <span>Menu</span>
            </a>
            <a 
                href="#portfolio" 
                @click="open = false" 
                class="mobile-nav-link group"
            >
                <span class="mobile-nav-icon">🖼️</span>
                <span>Galeri</span>
            </a>
            
            <a 
                href="#contact" 
                @click="open = false" 
                class="mobile-cta-button group mt-4"
            >
                <span>Hubungi Kami</span>
                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </a>
        </div>
    </div>
</nav>

<style>
.nav-link {
    @apply relative text-gray-700 font-medium tracking-wide transition duration-300;
}

.nav-text {
    @apply relative z-10;
}

.nav-link:hover .nav-text {
    @apply text-amber-600 transform translate-x-0.5;
}

.nav-underline {
    @apply absolute -bottom-1 left-0 w-0 h-1 bg-gradient-to-r from-amber-500 to-orange-500 rounded-full transition-all duration-300 group-hover:w-full;
}

.cta-button {
    @apply relative px-6 py-3 text-sm font-bold text-white rounded-full overflow-hidden transition-all duration-300 shadow-lg shadow-amber-500/20 hover:shadow-amber-500/40;
}

.cta-button-bg {
    @apply absolute inset-0 bg-gradient-to-r from-amber-600 to-orange-600 transition-transform duration-300 group-hover:scale-105;
}

.mobile-nav-link {
    @apply flex items-center gap-4 px-4 py-3 text-gray-700 font-medium rounded-lg hover:bg-gradient-to-r hover:from-amber-50 hover:to-orange-50 hover:text-amber-700 transition-all duration-300 border border-transparent hover:border-amber-200;
}

.mobile-nav-icon {
    @apply text-xl w-6 text-center;
}

.mobile-cta-button {
    @apply flex items-center justify-center px-6 py-4 text-white font-bold rounded-xl bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-700 hover:to-orange-700 shadow-md transition-all duration-300 active:scale-95;
}

[x-cloak] {
    display: none !important;
}
</style>