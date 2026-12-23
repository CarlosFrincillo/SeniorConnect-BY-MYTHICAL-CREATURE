@extends('layouts.app')
@section('title', 'SeniorConnect - Home')

@section('content')
<div class="min-h-screen flex flex-col justify-between bg-gradient-to-b from-[#f4f8ff] to-[#dce9fb]">
    <nav class="bg-white/90 backdrop-blur px-8 py-4 flex items-center justify-between shadow-sm">
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-xl font-extrabold text-[#1d2b53]">
            <span class="w-9 h-9 rounded-full bg-[#3f5199] text-white flex items-center justify-center">
                <i class="fa-solid fa-hand-holding-heart"></i>
            </span>
            SeniorConnect
        </a>

        <div class="hidden md:flex items-center gap-7 font-bold text-sm text-[#1d2b53]">
            <a href="{{ route('home') }}" class="hover:text-[#3f5199]">Home</a>
            <a href="{{ route('services') }}" class="hover:text-[#3f5199]">Services</a>
            <a href="#about" class="hover:text-[#3f5199]">About</a>
            <a href="{{ route('dashboard') }}" class="hover:text-[#3f5199]">Announcements</a>
            <a href="{{ route('requests.create') }}" class="hover:text-[#3f5199]">Contact</a>
        </div>

        @if(session('logged_user'))
            <a href="{{ route('dashboard') }}" class="bg-[#e8effc] hover:bg-[#d8e5fb] text-[#1d2b53] font-bold text-sm px-4 py-2 rounded-full flex items-center gap-2">
                <i class="fa-solid fa-user text-xs"></i> Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="bg-[#e8effc] hover:bg-[#d8e5fb] text-[#1d2b53] font-bold text-sm px-4 py-2 rounded-full flex items-center gap-2">
                <i class="fa-solid fa-user text-xs"></i> Login
            </a>
        @endif
    </nav>

    <main class="max-w-6xl mx-auto w-full px-8 py-12 grid md:grid-cols-2 gap-10 items-center">
        <div>
            <h1 class="text-5xl font-extrabold text-[#1d2b53] tracking-tight">SeniorConnect</h1>
            <h2 class="text-3xl font-extrabold text-[#1d2b53] mt-3 leading-tight">
                Care Today,<br>Support Tomorrow.
            </h2>
            <p class="text-[#3e4e73] mt-4 text-base max-w-md">
                A community-help platform for our beloved senior citizens in Calbayog.
            </p>
            <a href="{{ session('logged_user') ? route('dashboard') : route('login') }}" class="inline-flex items-center gap-2 mt-7 bg-[#f9c964] hover:bg-[#f5bc47] text-[#1d2b53] font-extrabold px-7 py-3 rounded-full shadow-sm transition">
                Get Started <i class="fa-solid fa-arrow-right text-sm"></i>
            </a>
        </div>

        <div class="flex justify-center">
            <div class="w-80 h-80 rounded-full bg-white/70 border-4 border-white shadow-md flex flex-col items-center justify-center text-center p-6">
                <i class="fa-solid fa-people-group text-7xl text-[#3f5199] mb-4"></i>
                <p class="font-bold text-[#1d2b53]">Calbayog Senior Community</p>
            </div>
        </div>
    </main>

    <section id="about" class="max-w-5xl mx-auto w-full px-8 pb-12">
        <div class="bg-white rounded-3xl shadow-md px-8 py-6 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-[#e7effe] text-[#3563b8] flex items-center justify-center text-xl">
                    <i class="fa-solid fa-users"></i>
                </div>
                <span class="font-extrabold text-[#1d2b53] leading-snug">Community<br>Support</span>
            </div>
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-[#e7effe] text-[#3563b8] flex items-center justify-center text-xl">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <span class="font-extrabold text-[#1d2b53] leading-snug">Trusted &<br>Secure</span>
            </div>
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-[#fdebf0] text-[#e25d7d] flex items-center justify-center text-xl">
                    <i class="fa-solid fa-heart"></i>
                </div>
                <span class="font-extrabold text-[#1d2b53] leading-snug">A More Caring<br>Calbayog</span>
            </div>
        </div>
    </section>
</div>
@endsection
