@extends('layout.app')

@section('content')
    <section class="container h-[80vh] mx-auto py-16 px-6 sm:px-8 lg:px-10">
        <div class="relative flex h-full w-full flex-col justify-between gap-12 md:flex-row md:items-center">
            <div class="self-start z-10 max-w-xl md:pr-8">
                <h1 class="text-4xl">hello there, I'm <span
                        class="inline-flex bg-white px-1 py-1/2 font-bold text-black">Nusvaa</span>!</h1>
                <p class="mt-2 text-lg text-paper/75">I'm a self-taught developer who enjoys creating beautiful,
                    functional
                    applications.</p>
            </div>
            <div class="z-10 max-w-sm md:self-end md:text-right">
                <p class="text-lg text-paper/75">"I don’t know how to do it yet, so I’ll just say yes and figure it out
                    before the deadline."</p>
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
                        <h2 class="text-3xl">about <span
                                class="inline-flex bg-white px-1 py-1/2 font-bold text-black">me</span></h2>
                        <p class="mt-2 text-lg text-paper/75">
                            Hey there! I'm <strong class="font-semibold text-white">Nusvaa</strong>, also known as
                            <strong class="font-semibold text-white">Nusvara</strong>. My real name is
                            <strong class="font-semibold text-white">Yusuf</strong>, and I'm a
                            <span
                                class="rounded bg-white/10 px-1.5 py-0.5 font-semibold text-white">{{ \Illuminate\Support\Carbon::parse('2008-11-01')->age }}-year-old</span>
                            high school student and developer from <strong
                                class="font-semibold text-white">Indonesia</strong>.
                            I'm currently interested in web development and machine learning.
                        </p>
                        <p class="mt-4 text-lg text-paper/75">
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
                            <span
                                class="mx-4 px-1.5 py-0.5 shrink-0 text-xl font-bold sm:text-2xl hover:bg-paper hover:text-black"
                                role="listitem">{{ $skill }}</span>
                            <span class="shrink-0 text-xl text-crimson sm:text-2xl" aria-hidden="true">✳</span>
                        @endforeach
                        @foreach (['Frontend Development', 'Backend Development', 'Machine Learning', 'Data Science', 'Cybersecurity', 'Database Management'] as $skill)
                            <span
                                class="mx-4 px-1.5 py-0.5 shrink-0 text-xl font-bold sm:text-2xl hover:bg-paper hover:text-black"
                                role="listitem">{{ $skill }}</span>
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
            <div>
                <div class="px-4 sm:px-6 lg:px-8">
                    <h2 class="text-3xl">ask <span class="inline-flex bg-white px-1 py-1/2 font-bold text-black">me</span>
                        anything</h2>
                    <p class="mt-2 text-lg text-paper/75">Curious about my work, interests, or how I got started? Start with
                        a question below.</p>
                    <p class="mt-2 text-sm text-paper/25">Still working on the ai chat feature.</p>
                </div>
                <div class="mt-8 border-t border-graphite">
                    <div data-ask-nusvaa class="overflow-hidden bg-ink">

                        <div class="flex h-80 flex-col">
                            <div data-chat-messages class="flex-1 space-y-5 overflow-y-auto p-4 sm:p-6" aria-live="polite">
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 text-crimson">&gt;</span>
                                    <p class="max-w-2xl text-base leading-relaxed text-paper/90 sm:text-lg">Hi! I'm Nusvaa's
                                        portfolio assistant. Ask me about his work, interests, or tech stack.</p>
                                </div>
                            </div>

                            <div class="border-t border-graphite p-3 sm:p-4">
                                <div class="mb-3 flex gap-2 overflow-x-auto pb-1" aria-label="Suggested questions">
                                    <button type="button" data-question="What do you do?"
                                        class="shrink-0 border border-graphite px-3 py-2 text-sm text-paper/80 transition-colors hover:border-paper/60 hover:bg-white/5 hover:text-white">what
                                        do you do?</button>
                                    <button type="button" data-question="What technologies do you use?"
                                        class="shrink-0 border border-graphite px-3 py-2 text-sm text-paper/80 transition-colors hover:border-paper/60 hover:bg-white/5 hover:text-white">your
                                        tech stack</button>
                                    <button type="button" data-question="What do you enjoy outside of tech?"
                                        class="shrink-0 border border-graphite px-3 py-2 text-sm text-paper/80 transition-colors hover:border-paper/60 hover:bg-white/5 hover:text-white">outside
                                        of tech</button>
                                </div>
                                <form data-chat-form
                                    class="flex items-center border border-graphite bg-white/[0.03] focus-within:border-paper/50">
                                    <label for="ask-nusvaa-input" class="sr-only">Ask Nusvaa a question</label>
                                    <span class="pl-4 text-crimson" aria-hidden="true">&gt;</span>
                                    <input id="ask-nusvaa-input" data-chat-input type="text" autocomplete="off"
                                        placeholder="Ask Nusvaa something..."
                                        class="min-w-0 flex-1 border-0 bg-transparent px-3 py-3 text-base text-white outline-none placeholder:text-paper/40">
                                    <button type="submit"
                                        class="m-1.5 shrink-0 border border-graphite px-3 py-2 text-xs text-paper transition-colors hover:border-paper/60 hover:bg-paper hover:text-ink sm:px-4">send
                                        ↗</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container mx-auto px-6 py-16 sm:px-8 lg:px-10">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl sm:text-4xl">what i can do for <span
                    class="inline-flex bg-white px-1 py-1/2 font-bold text-black">you</span></h2>
        </div>

        <div class="mt-8 grid gap-4 md:grid-cols-2">
            <article class="group relative overflow-hidden border border-graphite p-6">
                <div
                    class="pointer-events-none absolute -right-10 -top-16 h-40 w-40 rounded-full bg-crimson/10 blur-3xl transition-opacity group-hover:opacity-100">
                </div>
                <div class="relative flex items-start justify-between gap-6">
                    <div>
                        <h3 class="text-2xl sm:text-3xl"><span
                                class="inline-flex bg-white px-1 py-1/2 font-bold text-black">laravel</span> developer
                        </h3>
                        <p class="mt-4 max-w-md text-lg leading-relaxed text-paper/75">I build reliable websites from the
                            first line of code until deployment, with a backend-first mindset.</p>
                    </div>
                </div>
                <div class="mt-8 flex flex-wrap gap-2" aria-label="Laravel development capabilities">
                    <span class="border border-graphite px-2 py-1 text-xs text-paper/70">Laravel</span>
                    <span class="border border-graphite px-2 py-1 text-xs text-paper/70">REST API</span>
                    <span class="border border-graphite px-2 py-1 text-xs text-paper/70">Database</span>
                </div>
            </article>

            <article class="group relative overflow-hidden border border-graphite p-6">
                <div
                    class="pointer-events-none absolute -bottom-16 -left-10 h-40 w-40 rounded-full bg-green/10 blur-3xl transition-opacity group-hover:opacity-100">
                </div>
                <div class="relative flex items-start justify-between gap-6">
                    <div>
                        <h3 class="text-2xl sm:text-3xl"><span
                                class="inline-flex bg-white px-1 py-1/2 font-bold text-black">machine</span> learning
                        </h3>
                        <p class="mt-4 max-w-md text-lg leading-relaxed text-paper/75">I turn messy data into practical,
                            understandable models that solve a specific problem.</p>
                    </div>
                </div>
                <div class="mt-8 flex flex-wrap gap-2" aria-label="Machine learning capabilities">
                    <span class="border border-graphite px-2 py-1 text-xs text-paper/70">Python</span>
                    <span class="border border-graphite px-2 py-1 text-xs text-paper/70">Data analysis</span>
                    <span class="border border-graphite px-2 py-1 text-xs text-paper/70">Prediction</span>
                </div>
            </article>
        </div>
    </section>

    <section class="container mx-auto py-5 pb-11 px-6 sm:px-8 lg:px-10">
        <div class="border-1 border-graphite relative overflow-hidden">
            {{-- This is another subsection --}}
            <div class="px-4 pt-8 sm:px-6 lg:px-8">
                <div class="">
                    <h2 class="text-3xl">my <span
                            class="inline-flex bg-white px-1 py-1/2 font-bold text-black">projects</span>
                    </h2>
                    <p class="mt-2 text-lg text-paper/75">Here are some of my recent projects i highlighted. Click on the
                        project name to
                        view the live demo or the source code.</p>
                    <p class="mt-2 text-sm text-paper/25">Still havent fill the other 3 one yet.</p>
                </div>
                {{-- This is another subsection --}}
                <div class="py-4 flex flex-col gap-4">
                    <div class="py-4 border-t-1 border-graphite flex flex-col gap-6 md:flex-row md:items-stretch">
                        <div class="flex min-w-0 flex-1 flex-col justify-center">
                            <h2 class="text-xl">website that helps you track your <span
                                    class="inline-flex bg-white px-1 py-1/2 font-bold text-black">bad habits</span></h2>
                            <p class="mt-2 text-lg text-paper/75">
                                <strong class="font-semibold text-white">Veto Nusvaa</strong> is a simple habit tracking
                                website designed to help you recognize, monitor, and stop unwanted routines.
                            </p>
                            <p class="mt-4 text-lg text-paper/75">
                                It provides a clear overview of your progress and consistency, making it easier to build
                                healthier habits one day at a time. The project was built as a practical full-stack web
                                application from the interface through to data management.
                            </p>
                            <div class="flex flex-row gap-4">
                                <a href="https://vetonusvaa.rf.gd/?i=1" target="_blank" rel="noopener noreferrer"
                                    class="mt-4 text-blue-400 hover:underline hover:underline-offset-4">[
                                    /live demo ]</a>
                                <a href="https://github.com/NusvaraScript/veto-nusvaa" target="_blank" rel="noopener noreferrer"
                                    class="mt-4 text-blue-400 hover:underline hover:underline-offset-4">[
                                    /source ]</a>
                            </div>
                        </div>
                        <div class="flex w-full items-center justify-center md:w-1/2 md:shrink-0">
                            <img src="{{ asset('images/vetonusvaa.jpg') }}" alt="Veto Nusvaa habit tracker website preview"
                                class="h-52 w-auto border border-graphite object-contain">
                        </div>
                    </div>
                    <div class="py-4 border-t-1 border-graphite flex flex-col gap-6 md:flex-row md:items-stretch">
                        <div class="flex w-full items-center justify-center md:w-1/2 md:shrink-0">
                            <img src="{{ asset('images/vetonusvaa.jpg') }}" alt="Veto Nusvaa habit tracker website preview"
                                class="h-52 w-auto border border-graphite object-contain">
                        </div>
                        <div class="flex min-w-0 flex-1 flex-col justify-center">
                            <h2 class="text-xl">website that helps you track your <span
                                    class="inline-flex bg-white px-1 py-1/2 font-bold text-black">bad habits</span></h2>
                            <p class="mt-2 text-lg text-paper/75">
                                <strong class="font-semibold text-white">Veto Nusvaa</strong> is a simple habit tracking
                                website designed to help you recognize, monitor, and stop unwanted routines.
                            </p>
                            <p class="mt-4 text-lg text-paper/75">
                                It provides a clear overview of your progress and consistency, making it easier to build
                                healthier habits one day at a time. The project was built as a practical full-stack web
                                application from the interface through to data management.
                            </p>
                            <div class="flex flex-row gap-4">
                                <a href="https://vetonusvaa.rf.gd/?i=1" target="_blank" rel="noopener noreferrer"
                                    class="mt-4 text-blue-400 hover:underline hover:underline-offset-4">[
                                    /live demo ]</a>
                                <a href="https://github.com/NusvaraScript/veto-nusvaa" target="_blank" rel="noopener noreferrer"
                                    class="mt-4 text-blue-400 hover:underline hover:underline-offset-4">[
                                    /source ]</a>
                            </div>
                        </div>
                    </div>
                    <div class="py-4 border-t-1 border-graphite flex flex-col gap-6 md:flex-row md:items-stretch">
                        <div class="flex min-w-0 flex-1 flex-col justify-center">
                            <h2 class="text-xl">website that helps you track your <span
                                    class="inline-flex bg-white px-1 py-1/2 font-bold text-black">bad habits</span></h2>
                            <p class="mt-2 text-lg text-paper/75">
                                <strong class="font-semibold text-white">Veto Nusvaa</strong> is a simple habit tracking
                                website designed to help you recognize, monitor, and stop unwanted routines.
                            </p>
                            <p class="mt-4 text-lg text-paper/75">
                                It provides a clear overview of your progress and consistency, making it easier to build
                                healthier habits one day at a time. The project was built as a practical full-stack web
                                application from the interface through to data management.
                            </p>
                            <div class="flex flex-row gap-4">
                                <a href="https://vetonusvaa.rf.gd/?i=1" target="_blank" rel="noopener noreferrer"
                                    class="mt-4 text-blue-400 hover:underline hover:underline-offset-4">[
                                    /live demo ]</a>
                                <a href="https://github.com/NusvaraScript/veto-nusvaa" target="_blank" rel="noopener noreferrer"
                                    class="mt-4 text-blue-400 hover:underline hover:underline-offset-4">[
                                    /source ]</a>
                            </div>
                        </div>
                        <div class="flex w-full items-center justify-center md:w-1/2 md:shrink-0">
                            <img src="{{ asset('images/vetonusvaa.jpg') }}" alt="Veto Nusvaa habit tracker website preview"
                                class="h-52 w-auto border border-graphite object-contain">
                        </div>
                    </div>

                    <div class="py-4 border-t-1 border-graphite flex flex-col gap-6 md:flex-row md:items-stretch">
                        <div class="flex w-full items-center justify-center md:w-1/2 md:shrink-0">
                            <img src="{{ asset('images/vetonusvaa.jpg') }}" alt="Veto Nusvaa habit tracker website preview"
                                class="h-52 w-auto border border-graphite object-contain">
                        </div>
                        <div class="flex min-w-0 flex-1 flex-col justify-center">
                            <h2 class="text-xl">website that helps you track your <span
                                    class="inline-flex bg-white px-1 py-1/2 font-bold text-black">bad habits</span></h2>
                            <p class="mt-2 text-lg text-paper/75">
                                <strong class="font-semibold text-white">Veto Nusvaa</strong> is a simple habit tracking
                                website designed to help you recognize, monitor, and stop unwanted routines.
                            </p>
                            <p class="mt-4 text-lg text-paper/75">
                                It provides a clear overview of your progress and consistency, making it easier to build
                                healthier habits one day at a time. The project was built as a practical full-stack web
                                application from the interface through to data management.
                            </p>
                            <div class="flex flex-row gap-4">
                                <a href="https://vetonusvaa.rf.gd/?i=1" target="_blank" rel="noopener noreferrer"
                                    class="mt-4 text-blue-400 hover:underline hover:underline-offset-4">[
                                    /live demo ]</a>
                                <a href="https://github.com/NusvaraScript/veto-nusvaa" target="_blank" rel="noopener noreferrer"
                                    class="mt-4 text-blue-400 hover:underline hover:underline-offset-4">[
                                    /source ]</a>
                            </div>
                        </div>
                    </div>

                    <div class="absolute inset-x-0 bottom-0 z-20 flex h-64 items-end justify-center bg-gradient-to-t from-black via-black/80 to-black/20 px-6 pb-10 text-center">
                        <div>
                            <p class="text-base text-paper/90 sm:text-lg">check out more of my projects here</p>
                            <a href="{{ route('projects') }}"
                                class="mt-2 inline-block text-blue-400 hover:underline hover:underline-offset-4">[ /projects ]</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection