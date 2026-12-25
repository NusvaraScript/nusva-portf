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
        <div class="border-1 border-graphite py-8 px-4 sm:px-6 lg:px-8 grid grid-cols-1 gap-6 md:gap-8 md:grid-cols-3">
            <div class="flex items-center justify-center">
                <img src="{{ asset('images/pfp.jpg') }}" alt="Profile photo of Nusvaa"
                    class="aspect-square w-full max-w-64 border border-graphite object-cover">
            </div>
            <div class="col-span-2 py-15">
                <h2 class="text-3xl">about me</h2>
                <p class="mt-2 text-lg text-paper">
                    Hey there! I'm <strong class="font-semibold text-white">Nusvaa</strong>, also known as
                    <strong class="font-semibold text-white">Nusvara</strong>. My real name is
                    <strong class="font-semibold text-white">Yusuf</strong>, and I'm a
                    <span
                        class="rounded bg-white/10 px-1.5 py-0.5 font-semibold text-white">{{ \Illuminate\Support\Carbon::parse('2008-11-01')->age }}-year-old</span>
                    high school student and developer from <strong class="font-semibold text-white">Indonesia</strong>.
                    I'm currently interested in web development and machine learning.
                </p>
                <p class="mt-4 text-lg text-paper">
                    I am a full-stack developer. But i focus primarily on back-end development. Outside of tech, I enjoy
                    playing chess, taking photos, and occasionally sketching.
                </p>
            </div>
        </div>
    </section>
@endsection