@extends('layouts.app')

@section('title', 'Home')
@section('body_style', "font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; flex-direction: column;")

@section('content')
<main class="main-home" >
   <div class="flex w-full justify-start pt-30 pl-100">
    <img src="image/Pfp.png"
         class="w-100 h-100 rounded-full ring ring-offset-2 ring-white-600"
         alt="avatar-5" />
        <div class="flex flex-col items-center pt-30 pl-20">
            <h1 class="flex w-full justify-start  pl-5 text-4xl font-bold text-gray-500" style="font-family: 'Inter', sans-serif;">
            Hello, I'm 
            <br>
            &emsp;&emsp;Jonathan Adriel 
            <br>&emsp;&emsp;&emsp;&emsp;&emsp;Livanno !
        </h1>
            <a href="/about"
                class="mt-6 inline-flex items-center justify-center px-5 py-3 text-slate-900 text-base font-semibold rounded-full cursor-pointer bg-gray-600 hover:bg-slate-50 dark:hover:bg-neutral-800 border-2 border-white dark:border-neutral-700 transition-colors focus:outline-none focus-visible:ring-2">
                Get To Know Me
            </a>
        </div>
    </div>

</main>
@endsection
