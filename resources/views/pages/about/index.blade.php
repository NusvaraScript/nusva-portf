@extends('layout.app')

@section('content')
    <section class="container mx-auto py-16 px-6 sm:px-8 lg:px-10">
        <h1 class="text-4xl">who <span class="inline-flex bg-white px-1 py-1/2 font-bold text-black">am i</span>?</h1>
        <p class="mt-2 text-lg text-paper/75">i guess you can call me a developer. i think that's what i do.</p>
    </section>

    <section class="container mx-auto py-8 px-6 sm:px-8 lg:px-10">
        <div class="border-1 border-graphite">
            <div class="px-4 py-6 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-semibold">well.. hello there</h2>
                <p class="mt-2 text-lg text-paper/75">i build things. i like to think of myself as a full-stack
                    developer, but i mostly work on the back-end. i have experience with a variety of technologies, but my
                    main focus is on java and php.</p>
            </div>
            <div class="flex flex-col md:flex-row md:items-stretch">
                <div class="border-1 border-graphite md:w-1/2">
                    <div class="px-4 py-6 sm:px-6 lg:px-8">
                        <div class="flex items-center justify-between gap-4">
                            <h2 class="text-2xl font-semibold"><span
                                    class="inline-flex bg-white px-1 py-1/2 font-bold text-black">hackatime!!</span></h2>
                            @if ($hackatimeAvailable)
                                <a href="https://hackatime.hackclub.com/@Nusvaa" target="_blank" rel="noopener noreferrer"
                                    class="text-sm text-blue-400 hover:underline hover:underline-offset-4">[ /more ]</a>
                            @endif
                        </div>

                        @if ($hackatimeAvailable)
                            <div class="mt-6 grid grid-cols-2 gap-px overflow-hidden border-1 border-graphite bg-graphite">
                                <div class="bg-ink px-4 py-4">
                                    <p class="text-xs uppercase tracking-wider text-paper/50">total coded</p>
                                    <p class="mt-1 text-xl font-semibold text-paper">{{ $hackatimeStats['total'] }}</p>
                                </div>
                                <div class="bg-ink px-4 py-4">
                                    <p class="text-xs uppercase tracking-wider text-paper/50">coding streak</p>
                                    <p class="mt-1 text-xl font-semibold text-paper">{{ $hackatimeStats['streak'] }} days</p>
                                </div>
                            </div>

                            @if (count($hackatimeStats['languages']) > 0)
                                <div class="mt-6">
                                    <p class="text-xs uppercase tracking-wider text-paper/50">top languages</p>
                                    <div class="mt-3 flex flex-col gap-3">
                                        @foreach ($hackatimeStats['languages'] as $language)
                                            <div>
                                                <div class="flex items-center justify-between gap-4 text-sm">
                                                    <span class="text-paper/90">{{ $language['name'] }}</span>
                                                    <span class="text-paper/50">{{ $language['text'] }}</span>
                                                </div>
                                                <div class="mt-1.5 h-1 overflow-hidden bg-graphite">
                                                    <div class="h-full bg-white" style="width: {{ $language['percent'] }}%"></div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if (count($hackatimeStats['projects']) > 0)
                                <div class="mt-6">
                                    <p class="text-xs uppercase tracking-wider text-paper/50">recent projects</p>
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        @foreach ($hackatimeStats['projects'] as $project)
                                            <span class="border-1 border-graphite px-2 py-1 text-xs text-paper/75">
                                                {{ $project }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="mt-6 border-1 border-graphite px-4 py-5">
                                <p class="text-paper/75">Hackatime stats are temporarily unavailable.</p>
                                <p class="mt-2 text-sm text-paper/50">Public stats lookup may be disabled or the service may be
                                    offline.</p>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="border-1 border-graphite md:w-1/2">
                    <div class="px-4 py-6 sm:px-6 lg:px-8">
                        <div class="flex items-center justify-between gap-4">
                            <h2 class="text-2xl font-semibold"><span
                                    class="inline-flex bg-white px-1 py-1/2 font-bold text-black">music</span> history</h2>
                            <a href="https://open.spotify.com/user/31aapco5xeqdt32exhkaafdvpmxm" target="_blank"
                                rel="noopener noreferrer"
                                class="text-sm text-blue-400 hover:underline hover:underline-offset-4">[ /profile ]</a>
                        </div>
                        <p class="mt-2 text-paper/75">a collection of music i've been listening to lately.</p>
                        <div class="mt-4 flex flex-col gap-3">
                            <div class="overflow-hidden border-1 border-graphite bg-ink">
                                <a href="https://open.spotify.com/playlist/6aR1H1jqg8mZMNd22LOqhn" target="_blank"
                                    rel="noopener noreferrer" class="group flex flex-col sm:flex-row">
                                    <div
                                        class="aspect-square w-full shrink-0 overflow-hidden border-b-1 border-graphite sm:w-40 sm:border-b-0 sm:border-r-1">
                                        <img src="https://i.scdn.co/image/ab6775700000ee85267bc74ec57a77fc24687c45"
                                            alt="Playlist cover for hooh"
                                            class="h-full w-full object-cover grayscale-[15%] transition duration-300 group-hover:grayscale-0"
                                            loading="lazy">
                                    </div>
                                    <div class="flex min-w-0 flex-1 flex-col justify-between p-4">
                                        <div>
                                            <p class="text-xs uppercase tracking-wider text-paper/50">spotify playlist</p>
                                            <h3 class="mt-1 truncate text-xl font-semibold text-paper">hooh</h3>
                                            <p class="mt-2 line-clamp-2 text-sm text-paper/75">a collection of music i've
                                                been listening to lately.</p>
                                        </div>
                                        <span
                                            class="mt-4 text-sm text-blue-400 group-hover:underline group-hover:underline-offset-4">[
                                            /listen ]</span>
                                    </div>
                                </a>
                            </div>
                            <div class="overflow-hidden border-1 border-graphite bg-ink">
                                <a href="https://open.spotify.com/intl-id/album/3xAD4FqHiFTNzLPb1Z2fqG" target="_blank"
                                    rel="noopener noreferrer" class="group flex flex-col sm:flex-row">
                                    <div
                                        class="aspect-square w-full shrink-0 overflow-hidden border-b-1 border-graphite sm:w-40 sm:border-b-0 sm:border-r-1">
                                        <img src="https://image-cdn-fa.spotifycdn.com/image/ab67616d00001e022f68b4122ffac304cb2433ec"
                                            alt="Album cover for Ho-Kago Tea Time Ⅱ"
                                            class="h-full w-full object-cover grayscale-[15%] transition duration-300 group-hover:grayscale-0"
                                            loading="lazy">
                                    </div>
                                    <div class="flex min-w-0 flex-1 flex-col justify-between p-4">
                                        <div>
                                            <p class="text-xs uppercase tracking-wider text-paper/50">spotify album</p>
                                            <h3 class="mt-1 line-clamp-2 text-xl font-semibold text-paper">Ho-Kago Tea Time
                                                Ⅱ</h3>
                                            <p class="mt-2 line-clamp-2 text-sm text-paper/75">from K-On!! · standard
                                                edition</p>
                                        </div>
                                        <span
                                            class="mt-4 text-sm text-blue-400 group-hover:underline group-hover:underline-offset-4">[
                                            /listen ]</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="border-1 border-graphite">
                <div class="px-4 py-8 sm:px-6 lg:px-8">
                    <h2 class="text-2xl font-semibold text-center">my <span
                            class="inline-flex bg-white px-1 py-1/2 font-bold text-black">tech</span> stack</h2>
                    <p class="mt-2 text-lg text-paper/75 text-center">these are the tools and technologies i use to build,
                        design, and maintain my projects. i enjoy working across the stack, with a strong focus on back-end
                        development and the php ecosystem.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2">
                    @php
                        $techStack = [
                            ['name' => 'HTML', 'icon' => 'html5/html5-original.svg', 'description' => 'Markup language.', 'color' => 'bg-emerald-400', 'url' => 'https://developer.mozilla.org/docs/Web/HTML'],
                            ['name' => 'CSS', 'icon' => 'css3/css3-original.svg', 'description' => 'Styling language.', 'color' => 'bg-yellow-400', 'url' => 'https://developer.mozilla.org/docs/Web/CSS'],
                            ['name' => 'JavaScript', 'icon' => 'javascript/javascript-original.svg', 'description' => 'Programming language.', 'color' => 'bg-blue-400', 'url' => 'https://developer.mozilla.org/docs/Web/JavaScript'],
                            ['name' => 'Python', 'icon' => 'python/python-original.svg', 'description' => 'Programming language.', 'color' => 'bg-yellow-400', 'url' => 'https://www.python.org/'],
                            ['name' => 'Java', 'icon' => 'java/java-original.svg', 'description' => 'Programming language.', 'color' => 'bg-yellow-400', 'url' => 'https://www.java.com/'],
                            ['name' => 'Laravel', 'icon' => 'laravel/laravel-original.svg', 'description' => 'Backend framework.', 'color' => 'bg-emerald-400', 'url' => 'https://laravel.com/'],
                            ['name' => 'Node.js', 'icon' => 'nodejs/nodejs-original.svg', 'description' => 'Backend framework.', 'color' => 'bg-blue-400', 'url' => 'https://nodejs.org/'],
                            ['name' => 'PHP', 'icon' => 'php/php-original.svg', 'description' => 'Programming language.', 'color' => 'bg-emerald-400', 'url' => 'https://www.php.net/'],
                            ['name' => 'Tailwind', 'icon' => 'tailwindcss/tailwindcss-original.svg', 'description' => 'Frontend framework.', 'color' => 'bg-yellow-400', 'url' => 'https://tailwindcss.com/'],
                            ['name' => 'Bootstrap', 'icon' => 'bootstrap/bootstrap-original.svg', 'description' => 'Frontend framework.', 'color' => 'bg-yellow-400', 'url' => 'https://getbootstrap.com/'],
                            ['name' => 'MySQL', 'icon' => 'mysql/mysql-original.svg', 'description' => 'Database.', 'color' => 'bg-yellow-400', 'url' => 'https://www.mysql.com/'],
                            ['name' => 'SQLite', 'icon' => 'sqlite/sqlite-original.svg', 'description' => 'Database.', 'color' => 'bg-blue-400', 'url' => 'https://sqlite.org/'],
                        ];
                    @endphp

                    @foreach ($techStack as $technology)
                        <a href="{{ $technology['url'] }}" rel="noopener noreferrer" target="_blank"
                            class="group min-h-22 border-1 border-graphite px-4 py-5 hover:bg-ink">
                            <div class="flex flex-row items-center w-full justify-between">
                                <div class="flex flex-row items-center gap-2">
                                    <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/{{ $technology['icon'] }}"
                                        alt="{{ $technology['name'] }} logo"
                                        class="h-10 w-10 object-contain grayscale transition duration-300 group-hover:grayscale-0">
                                    <h3 class="font-semibold text-paper">{{ $technology['name'] }}</h3>
                                </div>
                                <p class="text-paper/75 justify-end font-bold">→</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="container mx-auto py-8 px-6 sm:px-8 lg:px-10">
        <h1 class="text-center mb-4"><span class="inline-flex bg-white px-1 py-1/2 font-bold text-black">Competition</span>
            I
            attended so far</h1>
        <ul class="relative mb-4 ml-8 border-l-2">
            <li class="mx-10 py-4 border-b border-dashed border-graphite">
                <div class="absolute">

                </div>
                <div class="flex flex-1 flex-col gap-1 justify-center">
                    <p class="text-paper/75">February 3, 2026</p>
                    <h3>LKS Dikmen Tingkat Kota Malang</h3>
                    <p class="text-paper/75">Malang, Indonesia</p>
                    <p class="text-paper/75 w-1/2">Participated in the competition, representing SMKN 9 Malang in the Data
                        Science field.</p>
                </div>
                <div>

                </div>
            </li>
        </ul>
    </section>

    <section class="container mx-auto py-8 pb-11 px-6 sm:px-8 lg:px-10">
        <div class="border-1 border-graphite">
            <div class="px-4 py-6 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-semibold">i forgot what this section supposed to be</h2>
                <p class="mt-2 text-lg text-paper/75">just a placeholder for the thing that i forgot</p>
            </div>
        </div>
    </section>

    <section class="container mx-auto py-8 pb-11 px-6 sm:px-8 lg:px-10">
        <div>
            <h1>This Website is My <span class="inline-flex bg-white px-1 py-1/2 font-bold text-black">Personal Space</span>
                on
                The Internet</h1>
            <p class="mt-6 text-paper/75">
                This website is my <span class="font-bold text-paper">Personal Space</span> on the internet, where I share
                my thoughts, projects, and experiences. It
                is
                a place where I can express myself freely and connect with like-minded individuals. I hope you enjoy
                exploring
                my website and learning more about me. This website is still a little messy, so you can think of it as a
                child trying new things for the first time. For the source code, you can visit my GitHub account! It is
                open source.
            </p>
            <p class="mt-6 text-paper/75">
                I hope you enjoy
                exploring
                my website and learning more about me. This website is still a little messy, so you can think of it as a
                child trying new things for the first time. For the source code, you can visit my GitHub account! It is
                open source.
            </p>
            <p class="mt-6 text-paper/75">
                In <span class="font-bold text-paper">recognition</span> of the inspiration that helped me build this
                website, here are the sites that inspired me!
            </p>
            <div class="mt-4 flex flex-wrap gap-x-4 gap-y-2">
                <a href="https://hexaa.sh/" target="_blank" rel="noopener noreferrer"
                    class="text-blue-400 hover:underline hover:underline-offset-4">[ /hexaa.sh ]</a>
                <a href="https://nusvaa.rf.gd/" target="_blank" rel="noopener noreferrer"
                    class="text-blue-400 hover:underline hover:underline-offset-4">[ /nusvaa.rf.gd ]</a>
            </div>
        </div>
    </section>
@endsection