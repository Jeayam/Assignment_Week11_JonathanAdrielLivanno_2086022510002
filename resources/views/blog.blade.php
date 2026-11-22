@extends('layouts.app')

@section('title', 'Blog')
@section('body_style', "font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; flex-direction: column;")

@section('content')
<section aria-labelledby="blog-latest-title" class="bg-white px-4 py-16 md:px-8 md:py-24 dark:bg-neutral-950">
   <div class="mx-auto max-w-7xl">
      <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
         <div class="max-w-2xl">
            <h2 id="blog-latest-title" class="text-3xl font-semibold tracking-tight text-balance text-neutral-950 sm:text-4xl dark:text-neutral-50">Tulisan Saya</h2>
            <p class="mt-4 text-lg/7 text-pretty text-neutral-600 dark:text-neutral-400">Catatan seputar proses belajar dan proyek yang sedang saya kerjakan.</p>
         </div>
      </div>
      @forelse ($blogs as $blog)
         <article class="mt-12 max-w-4xl border-b border-neutral-200 pb-8 dark:border-neutral-800">
            <p class="text-sm text-neutral-600 dark:text-neutral-400">
               <span class="font-medium">{{ $blog->category }}</span>
               <span aria-hidden="true"> · </span>
               <time datetime="{{ $blog->created_at->toDateString() }}">{{ $blog->created_at->format('M d, Y') }}</time>
            </p>
            <h3 class="mt-3 text-2xl font-semibold text-neutral-950 dark:text-neutral-50">{{ $blog->title }}</h3>
            <p class="mt-2 text-neutral-600 dark:text-neutral-400">{{ $blog->excerpt }}</p>
            <p class="mt-4 leading-relaxed text-neutral-700 dark:text-neutral-300">{{ $blog->body }}</p>
         </article>
      @empty
         <p class="mt-12 text-neutral-600 dark:text-neutral-400">Belum ada tulisan.</p>
      @endforelse
   </div>
</section>
@endsection
