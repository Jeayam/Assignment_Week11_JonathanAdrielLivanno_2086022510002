@extends('layouts.app')

@section('title', 'About')
@section('body_style', "font-family: 'Times New Roman', 'Serif'; min-height: 100vh; display: flex; flex-direction: column;")

@section('content')
<main class="main-home" >
            

         <div class="flex w-full justify-start pt-20 pl-80">
            <img src="image/stackphoto.PNG" alt="Profile Photo" width="600">
            <div class="max-w-4xl pl-15 pt-50 lg:max-w-6xl">
               <div class="mb-12 max-w-3xl  md:mb-16">
                  <h2 class="text-3xl mb-6 text-slate-900 font-bold md:text-4xl dark:text-slate-50"><span>About</span> <span class="text-gray-900 font-bold">Me</span></h2>
                  <p class="text-xl text-slate-600 leading-relaxed dark:text-slate-400">Hey, I'm a developer in progress, driven by curiosity and a passion for technology.
                  From writing code to experimenting with AI, 
                  I enjoy the process of learning, building, and refining ideas into real-world projects. 
                  Every project is an opportunity to push boundaries and become better at what I do.</p>
               </div></div>

         </main>
@endsection