@extends('layouts.auth')

@section('content')
@php
    $portal = $portal ?? 'customer';
    $badgeText = match ($portal) {
        'admin' => '🛡️ Admin Console Security',
        'seller' => '🏪 Seller Studio Security',
        default => '🔑 Account Security',
    };
    $heading = match ($portal) {
        'admin' => 'Reset Admin Password',
        'seller' => 'Reset Seller Password',
        default => 'Forgot Password?',
    };
    $submitRoute = match ($portal) {
        'admin' => route('admin.password.email'),
        'seller' => route('seller.password.email'),
        default => route('password.email'),
    };
    $loginRoute = match ($portal) {
        'admin' => route('admin.login'),
        'seller' => route('seller.login'),
        default => route('login'),
    };
    $loginLabel = match ($portal) {
        'admin' => 'Return to Admin Sign In',
        'seller' => 'Return to Seller Sign In',
        default => 'Return to Sign In',
    };
    $emailPlaceholder = match ($portal) {
        'admin' => 'admin@onestall.in',
        'seller' => 'seller@onestall.in',
        default => 'you@example.com',
    };
@endphp

<div class="bg-white rounded-3xl p-7 sm:p-9 border border-slate-200/90 shadow-xl shadow-slate-200/50 space-y-6"
     x-data="{ loading: false }">
    <!-- Header -->
    <div>
        <div class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full bg-blue-50 text-[#0056D2] border border-blue-100 text-xs font-bold mb-3">
            <span>{{ $badgeText }}</span>
        </div>
        <h2 class="text-2xl sm:text-3xl font-black tracking-tight text-slate-900">
            {{ $heading }}
        </h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Enter your registered account email and we'll send you a secure password reset link.
        </p>
    </div>

    @if (session('status'))
        <x-alert type="success" :message="session('status')" />
    @endif

    @if (session('dev_reset_url'))
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs space-y-2">
            <div class="font-bold">Local Dev Mode (Mail Driver: log)</div>
            <p class="text-[11px] text-amber-800">SMTP email is logged locally. Use the button below to open your password reset link directly:</p>
            <a href="{{ session('dev_reset_url') }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs transition">
                Open Password Reset Link &rarr;
            </a>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            <div class="font-bold flex items-center space-x-1.5">
                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Please check the error:</span>
            </div>
            <ul class="list-disc list-inside text-rose-700 pl-1 text-[11px]">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $submitRoute }}" class="space-y-4" @submit="loading = true">
        @csrf
        <input type="hidden" name="portal" value="{{ $portal }}">

        <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                Account Email Address
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                </div>
                <input 
                    type="email" 
                    id="email"
                    name="email" 
                    value="{{ old('email') }}" 
                    placeholder="{{ $emailPlaceholder }}" 
                    required 
                    autofocus 
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-slate-900 text-xs sm:text-sm font-medium focus:bg-white focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition outline-none"
                />
            </div>
        </div>

        <button 
            type="submit" 
            :disabled="loading"
            class="w-full py-3 px-4 rounded-xl font-black text-sm text-white bg-[#0056D2] hover:bg-[#0044A8] active:bg-[#003887] shadow-lg shadow-blue-600/25 transition flex items-center justify-center space-x-2 cursor-pointer disabled:opacity-70 disabled:cursor-not-allowed"
        >
            <svg x-show="loading" x-cloak class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
            <span x-text="loading ? 'Sending Reset Link...' : 'Email Password Reset Link'">Email Password Reset Link</span>
            <svg x-show="!loading" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </button>
    </form>

    <div class="pt-4 border-t border-slate-100 text-center">
        <a href="{{ $loginRoute }}" class="text-xs font-bold text-[#0056D2] hover:text-[#0044A8] inline-flex items-center space-x-1">
            <span>&larr;</span>
            <span>{{ $loginLabel }}</span>
        </a>
    </div>
</div>
@endsection
