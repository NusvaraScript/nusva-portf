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
                <p class="mt-2 text-lg text-paper/75">i build things for the web. i like to think of myself as a full-stack
                    developer, but i mostly work on the front-end. i have experience with a variety of technologies, but my
                    main focus is on javascript and php.</p>
            </div>
            <div class="flex flex-col md:flex-row md:items-stretch">
                <div class="border-1 border-graphite md:w-1/2">
                    <div class="px-4 py-6 sm:px-6 lg:px-8">
                        <div class="flex items-center justify-between gap-4">
                            <h2 class="text-2xl font-semibold"><span class="inline-flex bg-white px-1 py-1/2 font-bold text-black">hackatime!!</span></h2>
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
                                <p class="mt-2 text-sm text-paper/50">Public stats lookup may be disabled or the service may be offline.</p>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="border-1 border-graphite md:w-1/2">
                    <div class="px-4 py-6 sm:px-6 lg:px-8">
                        <h2 class="text-2xl font-semibold"><span class="inline-flex bg-white px-1 py-1/2 font-bold text-black">music</span> history</h2>
                        <p class="mt-2 text-lg text-paper/75">i build things for the web. i like to think of myself as a
                            full-stack developer, but i mostly work on the front-end. i have experience with a variety of
                            technologies, but my main focus is on javascript and php.</p>
                    </div>
                </div>
            </div>
            <div class="border-1 border-graphite">
                <div class="px-4 py-6 sm:px-6 lg:px-8">
                    <h2 class="text-2xl font-semibold text-center">my <span class="inline-flex bg-white px-1 py-1/2 font-bold text-black">tech</span> stack</h2>
                    <p class="mt-2 text-lg text-paper/75 text-center">i build things for the web. i like to think of myself as a
                        full-stack developer, but i mostly work on the front-end. i have experience with a variety of
                        technologies, but my main focus is on javascript and php.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="container mx-auto py-8 px-6 sm:px-8 lg:px-10">
        <h1 class="text-center mb-4"><span class="inline-flex bg-white px-1 py-1/2 font-bold text-black">Competition</span> I
            attended so far</h1>
        <ul class="relative mb-4 ml-8 border-l-2">
            <li class="mx-10 py-4 border-b border-dashed border-graphite">
                <div class="absolute">

                </div>
                <div class="flex flex-1 flex-col gap-1 justify-center">
                    <p class="text-paper/75">February 3, 2026</p>
                    <h3>LKS Dikmen Tingkat Kota Malang</h3>
                    <p class="text-paper/75">Malang, Indonesia</p>
                    <p class="text-paper/75 w-1/2">Participated in the competition, representing SMKN 9 Malang in the Data Science field.</p>
                </div>
                <div>

                </div>
            </li>
        </ul>
    </section>

    <section class="container mx-auto py-8 pb-11 px-6 sm:px-8 lg:px-10">
        <div class="border-1 border-graphite">
            <div class="px-4 py-6 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-semibold">what i do</h2>
                <p class="mt-2 text-lg text-paper/75">i build things for the web. i like to think of myself as a full-stack
                    developer, but i mostly work on the front-end. i have experience with a variety of technologies, but my
                    main focus is on javascript and php.</p>
            </div>
        </div>
    </section>

    <section class="container mx-auto py-8 pb-11 px-6 sm:px-8 lg:px-10">
        <div>
            <h1>This Website is My <span class="inline-flex bg-white px-1 py-1/2 font-bold text-black">Personal Space</span>
                on
                The Internet</h1>
            <p class="mt-6 text-paper/75">
                This website is my <span class="font-bold text-paper">Personal Space</span> on the internet, where I share my thoughts, projects, and experiences. It
                is
                a place where I can express myself freely and connect with like-minded individuals. I hope you enjoy
                exploring
                my website and learning more about me. This website is still a little messy, so you can think of it as a
                child trying new things for the first time. For the source code, you can visit my GitHub account! It is
                open source.
            </p>
            <p class="mt-6 text-paper/75">
                In <span class="font-bold text-paper">recognition</span> of the inspiration that helped me build this website, here are the sites that inspired me!
            </p>
            <div class="mt-4 flex flex-wrap gap-x-4 gap-y-2">
                <a href="https://hexaa.sh/" target="_blank" rel="noopener noreferrer"
                    class="text-blue-400 hover:underline hover:underline-offset-4">[ /hexaa.sh ]</a>
            </div>
        </div>
    </section>
@endsection