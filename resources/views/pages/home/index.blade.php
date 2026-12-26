@extends('layout.app')

@section('content')
    <section class="container mx-auto py-16 px-6 sm:px-8 lg:px-10">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 md:items-center">
            <div class="">
                <h1 class="text-4xl">hello there, I'm Nusvaaa!</h1>
                <p class="mt-2 text-lg text-paper">I'm a self-taught developer who enjoys creating beautiful, functional
                    applications.</p>
            </div>
            <div>

            </div>
        </div>
    </section>

    <section class="container mx-auto py-5 px-6 sm:px-8 lg:px-10">
        <div class="border-1 border-graphite ">
            {{-- This is another subsection --}}
            <div class="px-4 pt-8 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-6 md:flex-row md:items-stretch md:gap-8">
                    <div class="flex w-full items-center justify-center md:w-1/3 md:shrink-0 md:justify-start">
                        <img src="{{ asset('images/pfp.jpg') }}" alt="Profile photo of Nusvaa"
                            class="aspect-square w-full max-w-64 border border-graphite object-cover">
                    </div>
                    <div class="flex min-w-0 flex-1 flex-col justify-center">
                        <h2 class="text-3xl">about me</h2>
                        <p class="mt-2 text-lg text-paper">
                            Hey there! I'm <strong class="font-semibold text-white">Nusvaa</strong>, also known as
                            <strong class="font-semibold text-white">Nusvara</strong>. My real name is
                            <strong class="font-semibold text-white">Yusuf</strong>, and I'm a
                            <span
                                class="rounded bg-white/10 px-1.5 py-0.5 font-semibold text-white">{{ \Illuminate\Support\Carbon::parse('2008-11-01')->age }}-year-old</span>
                            high school student and developer from <strong
                                class="font-semibold text-white">Indonesia</strong>.
                            I'm currently interested in web development and machine learning.
                        </p>
                        <p class="mt-4 text-lg text-paper">
                            I am a full-stack developer. But i focus primarily on back-end development. Outside of tech, I
                            enjoy
                            playing chess, taking photos, and occasionally sketching.
                        </p>
                        <a href="{{ route('about') }}" class="mt-4 text-blue-400 hover:underline hover:underline-offset-4">[
                            /about ]</a>
                    </div>
                </div>
            </div>
            {{-- This is another subsection --}}
            <div class="pb-8">
                <div class="relative mt-8 overflow-hidden border-y border-graphite py-4" aria-label="Areas of expertise">
                    <div class="flex w-max animate-marquee hover:[animation-play-state:paused]" role="list">
                        @foreach (['Frontend Development', 'Backend Development', 'Machine Learning', 'Data Science', 'Cybersecurity', 'Database Management'] as $skill)
                            <span class="mx-4 px-1.5 py-0.5 shrink-0 text-xl font-bold sm:text-2xl hover:bg-paper hover:text-black" role="listitem">{{ $skill }}</span>
                            <span class="shrink-0 text-xl text-crimson sm:text-2xl" aria-hidden="true">✳</span>
                        @endforeach
                        @foreach (['Frontend Development', 'Backend Development', 'Machine Learning', 'Data Science', 'Cybersecurity', 'Database Management'] as $skill)
                            <span class="mx-4 px-1.5 py-0.5 shrink-0 text-xl font-bold sm:text-2xl hover:bg-paper hover:text-black" role="listitem">{{ $skill }}</span>
                            <span class="shrink-0 text-xl text-crimson sm:text-2xl" aria-hidden="true">✳</span>
                        @endforeach
                    </div>
                    <div
                        class="pointer-events-none absolute inset-y-0 left-0 w-12 bg-linear-to-r from-ink to-transparent sm:w-20">
                    </div>
                    <div
                        class="pointer-events-none absolute inset-y-0 right-0 w-12 bg-linear-to-l from-ink to-transparent sm:w-20">
                    </div>
                </div>
            </div>
            {{-- This is another subsection --}}
            <div class="px-4 pb-8 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h2 class="text-3xl">ask me anything</h2>
                    <h2 class="mt-2 text-xl">have more questions about me? go ahead and ask.</h2>
                </div>
                <div class="mt-4 border-1 border-graphite">
                    <div class="h-96 w-full bg-ink p-4 text-lg text-paper">
                        <p class="text-center">this section is under construction.</p>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection