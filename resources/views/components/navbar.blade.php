<header id="navbar" class="bg-ink border-b-2 border-graphite text-white sticky top-0 z-50 py-4 transition-all duration-300">
    <nav class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center">
            <div class="flex items-center">
                <a id="navbar-logo" href="{{ url('/') }}" class="text-2xl font-semibold transition-all duration-300">Nusvaa</a>
            </div>
            <div class="hidden md:flex space-x-4">
                <a href="{{ url('/') }}" class="hover:text-paper">Home</a>
                <a href="{{ url('/about') }}" class="hover:text-paper">About</a>
                <a href="{{ url('/contact') }}" class="hover:text-paper">Contact</a>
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
                navbar.classList.remove('py-4');
                navbar.classList.add('py-3', 'shadow-lg', 'backdrop-blur-sm', 'border-b-2', 'border-graphite');

                logo.classList.remove('text-2xl');
                logo.classList.add('text-xl');
            } else {
                // Kembali ke ukuran awal
                navbar.classList.add('py-4');
                navbar.classList.remove('py-3', 'shadow-lg', 'backdrop-blur-sm', 'border-b-2', 'border-graphite');

                logo.classList.add('text-2xl');
                logo.classList.remove('text-xl');
            }
        });
    </script>
@endpush