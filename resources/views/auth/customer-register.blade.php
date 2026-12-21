@extends('layouts.auth')

@section('content')
<div class="bg-white rounded-3xl p-7 sm:p-9 border border-slate-200/90 shadow-xl shadow-slate-200/50 space-y-6"
     x-data="{ showPass: false, showConfirm: false, loading: false }">
    <!-- Header -->
    <div>
        <div class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full bg-blue-50 text-[#0056D2] text-xs font-bold mb-3 border border-blue-100">
            <span>✨ Customer Registration</span>
        </div>
        <h2 class="text-2xl sm:text-3xl font-black tracking-tight text-slate-900">
            Create an account
        </h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Sign up to browse products, track orders in real-time, and get exclusive member deals.
        </p>
    </div>

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
            <div class="font-bold flex items-center space-x-1.5">
                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Please fix the following issues:</span>
            </div>
            <ul class="list-disc list-inside text-rose-700 pl-1 text-[11px]">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Registration Form -->
    <form method="POST" action="{{ route('register') }}" class="space-y-4" @submit="loading = true">
        @csrf

        <div>
            <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                Full Name
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <input 
                    type="text" 
                    id="name"
                    name="name" 
                    value="{{ old('name') }}" 
                    placeholder="e.g. Ramesh Kumar" 
                    required 
                    autofocus 
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-slate-900 text-xs sm:text-sm font-medium focus:bg-white focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition outline-none"
                />
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Email Address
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
                        placeholder="name@example.com" 
                        required 
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-slate-900 text-xs sm:text-sm font-medium focus:bg-white focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition outline-none"
                    />
                </div>
            </div>

            <div>
                <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Mobile Number
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <input 
                        type="tel" 
                        id="phone"
                        name="phone" 
                        value="{{ old('phone') }}" 
                        placeholder="9876543210" 
                        required 
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-slate-900 text-xs sm:text-sm font-medium focus:bg-white focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition outline-none"
                    />
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Password
                </label>
                <div class="relative">
                    <input 
                        :type="showPass ? 'text' : 'password'" 
                        id="password"
                        name="password" 
                        placeholder="Min. 8 characters" 
                        required 
                        class="w-full pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-slate-900 text-xs sm:text-sm font-medium focus:bg-white focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition outline-none"
                    />
                    <button 
                        type="button" 
                        @click="showPass = !showPass"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                        tabindex="-1"
                    >
                        <svg x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <svg x-show="showPass" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                    </button>
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                    Confirm Password
                </label>
                <div class="relative">
                    <input 
                        :type="showConfirm ? 'text' : 'password'" 
                        id="password_confirmation"
                        name="password_confirmation" 
                        placeholder="Re-enter password" 
                        required 
                        class="w-full pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-300 bg-slate-50 text-slate-900 text-xs sm:text-sm font-medium focus:bg-white focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition outline-none"
                    />
                    <button 
                        type="button" 
                        @click="showConfirm = !showConfirm"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                        tabindex="-1"
                    >
                        <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <svg x-show="showConfirm" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                    </button>
                </div>
            </div>
        </div>

        @if(filter_var(setting('referral_enabled', '1'), FILTER_VALIDATE_BOOLEAN))
            @php
                $prefillRef = old('referral_code', (string) request()->query('ref', ''));
                $welcomeBonus = (float) setting('referral_referee_bonus', 50);
            @endphp
            <div class="p-3.5 rounded-2xl bg-emerald-50/70 border border-emerald-200/80 space-y-1.5">
                <div class="flex items-center justify-between">
                    <label for="referral_code" class="block text-xs font-bold uppercase tracking-wider text-emerald-900">
                        🎁 Referral Code (Optional)
                    </label>
                    @if($welcomeBonus > 0)
                        <span class="text-[10px] font-black px-2 py-0.5 rounded-full bg-emerald-600 text-white">
                            Get ₹{{ number_format($welcomeBonus) }} Wallet Bonus
                        </span>
                    @endif
                </div>
                <input
                    type="text"
                    id="referral_code"
                    name="referral_code"
                    value="{{ $prefillRef }}"
                    maxlength="20"
                    placeholder="Have a friend's referral code? e.g. OSROHA1234"
                    class="w-full px-3.5 py-2 rounded-xl border border-emerald-300 bg-white text-slate-900 text-xs sm:text-sm font-mono font-bold uppercase focus:border-[#0056D2] focus:ring-2 focus:ring-[#0056D2]/20 transition outline-none"
                />
            </div>
        @endif

        <p class="text-[11px] text-slate-500 leading-normal">
            By creating an account, you agree to {{ setting('name', 'OneStall') }}'s <a href="#" class="text-[#0056D2] font-semibold hover:underline">Terms of Service</a> and <a href="#" class="text-[#0056D2] font-semibold hover:underline">Privacy Policy</a>.
        </p>

        <button 
            type="submit" 
            :disabled="loading"
            class="w-full py-3 px-4 rounded-xl font-black text-sm text-white bg-[#0056D2] hover:bg-[#0044A8] active:bg-[#003887] shadow-lg shadow-blue-600/25 transition flex items-center justify-center space-x-2 cursor-pointer disabled:opacity-70 disabled:cursor-not-allowed"
        >
            <svg x-show="loading" x-cloak class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
            <span x-text="loading ? 'Creating Account...' : 'Create Account'">Create Account</span>
            <svg x-show="!loading" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </button>
    </form>

    <!-- Footer Links -->
    <div class="pt-4 border-t border-slate-100 text-center space-y-2">
        <p class="text-xs text-slate-500">
            Already have an account? 
            <a href="{{ route('login') }}" class="font-bold text-[#0056D2] hover:text-[#0044A8]">
                Sign in here &rarr;
            </a>
        </p>
        <p class="text-xs text-slate-400">
            Want to sell products on {{ setting('name', 'OneStall') }}? 
            <a href="{{ route('seller.register') }}" class="font-bold text-slate-700 hover:text-[#0056D2]">
                Join as Seller &rarr;
            </a>
        </p>
    </div>
</div>
@endsection
