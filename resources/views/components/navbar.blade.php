<header id="navbar" class="sticky top-0 z-50 border-b border-white/10 bg-ink/70 py-4 text-white shadow-lg backdrop-blur-md transition-all duration-300">
    <nav class="container mx-auto px-6 sm:px-8 lg:px-10">
        <div class="flex justify-between items-center">
            <div class="flex items-center">
                <a id="navbar-logo" href="{{ route('home') }}" class="inline-flex bg-white px-2 py-1 text-2xl font-bold text-black transition-all duration-300">nusvaa</a>
            </div>
            <div class="hidden md:flex space-x-4">
                <a href="{{ route('home') }}" class="hover:text-paper">home</a>
                <a href="{{ route('about') }}" class="hover:text-paper">about</a>
                <a href="{{ route('projects') }}" class="hover:text-paper">projects</a>
                <a href="{{ route('blog') }}" class="hover:text-paper">blog</a>
                <a href="{{ route('guestbook') }}" class="hover:text-paper">guestbook</a>
                <a href="{{ route('contact') }}" class="hover:text-paper">contact</a>
            </div>
        </div>
    </nav>
</header>

@push('js')
    <script>
        const navbar = document.getElementById('navbar');
        const logo = document.getElementById('navbar-logo');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                // Ukuran mengecil
                navbar.classList.remove('py-4', 'border-ink');
                navbar.classList.add('py-3', 'shadow-lg', 'border-b-1', 'border-graphite');

                logo.classList.remove('text-2xl');
                logo.classList.add('text-xl');
            } else {
                // Kembali ke ukuran awal
                navbar.classList.add('py-4', 'border-ink');
                navbar.classList.remove('py-3', 'shadow-lg', 'border-b-1', 'border-graphite');

                logo.classList.add('text-2xl');
                logo.classList.remove('text-xl');
            }
        });
    </script>
@endpush