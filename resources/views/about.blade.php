@extends('layouts.app')

@section('title', 'About')
@section('body_style', "font-family: 'Times New Roman', 'Serif'; min-height: 100vh; display: flex; flex-direction: column;")

@section('content')
<main class="main-home">
   @forelse ($abouts as $about)
      <div class="flex w-full flex-col items-center justify-start gap-8 px-8 pt-20 lg:flex-row lg:px-20">
         <img src="{{ asset('image/stackphoto.PNG') }}" alt="Profile Photo" width="600">
         <div class="max-w-4xl lg:pl-15">
            <div class="mb-12 max-w-3xl md:mb-16">
               <h2 class="mb-6 text-3xl font-bold text-slate-900 md:text-4xl dark:text-slate-50">
                  {{ $about->name }}
               </h2>
               <p class="text-xl leading-relaxed text-slate-600 dark:text-slate-400">
                  {{ $about->description }}
               </p>
               @if ($about->body)
                  <p class="mt-4 text-lg leading-relaxed text-slate-600 dark:text-slate-400">
                     {{ $about->body }}
                  </p>
               @endif
            </div>
         </div>
      </div>
   @empty
      <p class="px-8 py-16 text-center text-gray-600">Informasi tentang saya belum tersedia.</p>
   @endforelse
</main>
@endsection