@php
    $user = auth()->user();
    $isSeller = request()->is('seller*') || ($user && ($user->seller !== null || $user->hasRole('seller')));
    $isAdmin = request()->is('admin*') || ($user && ($user->hasRole('admin') || $user->hasRole('super_admin')));
    $useDashboard = request()->is('seller*') || request()->is('admin*') || $isSeller || $isAdmin;
    $portal = request()->is('admin*') ? 'admin' : ($isSeller ? 'seller' : 'admin');
@endphp

@extends($useDashboard ? 'layouts.dashboard' : 'layouts.storefront', [
    'portal' => $portal,
    'title' => 'Notifications & Preferences - ' . setting('name', 'OneStall')
])

@section('content')
<div class="{{ $useDashboard ? 'space-y-6' : 'min-h-screen bg-slate-50/60 py-6 sm:py-10' }}" x-data="{ activeTab: 'inbox', filter: 'all' }">
    <div class="{{ $useDashboard ? '' : 'max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6' }}">

        <!-- Breadcrumbs Navigation (For Storefront/Customer Mode) -->
        @if(!$useDashboard)
            <nav class="flex items-center space-x-2 text-xs font-semibold text-slate-400">
                <a href="{{ route('home') }}" class="hover:text-[#0056D2] transition">Home</a>
                <span>&rsaquo;</span>
                <a href="{{ route('customer.profile') }}" class="hover:text-[#0056D2] transition">My Account</a>
                <span>&rsaquo;</span>
                <span class="text-slate-800 font-bold">Notifications</span>
            </nav>
        @endif

        <!-- Session Feedback Alerts -->
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center justify-between shadow-xs">
                <div class="flex items-center space-x-2.5">
                    <span class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center text-xs font-black">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" @click="$el.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 text-lg font-bold leading-none cursor-pointer">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-semibold flex items-center justify-between shadow-xs">
                <div class="flex items-center space-x-2.5">
                    <span class="w-6 h-6 rounded-full bg-rose-600 text-white flex items-center justify-center text-xs font-black">✕</span>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" @click="$el.parentElement.remove()" class="text-rose-500 hover:text-rose-700 text-lg font-bold leading-none cursor-pointer">&times;</button>
            </div>
        @endif

        <!-- Page Header Banner (OneStall Royal Blue Gradient Theme) -->
        <div class="bg-gradient-to-r from-[#0056D2] via-[#004bb8] to-[#003882] rounded-2xl sm:rounded-3xl p-5 sm:p-7 text-white flex flex-col md:flex-row md:items-center justify-between gap-5 shadow-sm relative overflow-hidden">
            <!-- Background Decorative Accents -->
            <div class="absolute -right-6 -bottom-6 w-44 h-44 rounded-full bg-white/5 pointer-events-none"></div>
            <div class="absolute right-32 -top-12 w-32 h-32 rounded-full bg-white/5 pointer-events-none"></div>

            <div class="relative z-10 flex items-start sm:items-center space-x-4">
                <div class="w-12 h-12 rounded-2xl bg-white/15 backdrop-blur-md border border-white/20 flex items-center justify-center shrink-0 shadow-xs">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </div>
                <div>
                    <div class="flex items-center space-x-3">
                        <h1 class="text-xl sm:text-2xl font-black tracking-tight text-white">Notifications &amp; Alerts</h1>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-black {{ $unreadCount > 0 ? 'bg-amber-400 text-amber-950 shadow-xs' : 'bg-white/20 text-white' }}">
                            {{ $unreadCount }} Unread
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-blue-100 font-medium mt-1">Review live order alerts, payouts, returns, stock notices, and manage your communication preferences.</p>
                </div>
            </div>

            <div class="relative z-10 flex items-center space-x-2.5 shrink-0 self-start md:self-auto">
                @if($unreadCount > 0)
                    <form method="POST" action="{{ route('notifications.mark_all_read') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 text-xs font-extrabold rounded-xl bg-white text-[#0056D2] hover:bg-blue-50 transition shadow-sm flex items-center space-x-1.5 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                            <span>Mark All Read</span>
                        </button>
                    </form>
                @endif
                <form method="POST" action="{{ route('notifications.clear_all') }}" onsubmit="return confirm('Are you sure you want to delete all notifications?');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3.5 py-2 text-xs font-bold rounded-xl bg-white/10 hover:bg-rose-600 text-white border border-white/20 transition shadow-xs flex items-center space-x-1.5 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        <span>Clear All</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <div class="bg-white rounded-2xl border border-slate-200 px-4 pt-2 shadow-xs flex space-x-6 sm:space-x-8 text-xs sm:text-sm font-bold">
            <button 
                type="button"
                @click="activeTab = 'inbox'"
                :class="activeTab === 'inbox' ? 'border-[#0056D2] text-[#0056D2] font-black' : 'border-transparent text-slate-500 hover:text-slate-900'"
                class="py-3 px-1 border-b-2 flex items-center space-x-2 transition cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                <span>Inbox Alerts</span>
                @if($unreadCount > 0)
                    <span class="ml-1.5 bg-[#0056D2] text-white rounded-full text-[10px] font-black px-2 py-0.5">{{ $unreadCount }}</span>
                @endif
            </button>

            <button 
                type="button"
                @click="activeTab = 'preferences'"
                :class="activeTab === 'preferences' ? 'border-[#0056D2] text-[#0056D2] font-black' : 'border-transparent text-slate-500 hover:text-slate-900'"
                class="py-3 px-1 border-b-2 flex items-center space-x-2 transition cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                <span>Channel Preferences &amp; Notification Settings</span>
            </button>
        </div>

        <!-- Tab 1: In-App Notifications Feed -->
        <div x-show="activeTab === 'inbox'" class="space-y-4">
            @if($notifications->isEmpty())
                <div class="bg-white border border-slate-200 rounded-3xl p-12 text-center shadow-xs space-y-4">
                    <div class="w-16 h-16 rounded-2xl bg-blue-50 text-[#0056D2] flex items-center justify-center mx-auto shadow-xs">
                        <svg class="w-8 h-8 text-[#0056D2]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">You're all caught up!</h3>
                        <p class="text-xs text-slate-500 max-w-sm mx-auto mt-1">No active alerts or messages in your inbox. New orders, dispatch notices, and account updates will appear here.</p>
                    </div>
                </div>
            @else
                <div class="bg-white border border-slate-200 rounded-2xl sm:rounded-3xl shadow-xs overflow-hidden divide-y divide-slate-100">
                    @foreach($notifications as $n)
                        @php
                            $data = $n->data;
                            $isUnread = is_null($n->read_at);
                            $title = $data['title'] ?? 'Notification';
                            $message = $data['message'] ?? '';
                            $actionUrl = $data['action_url'] ?? null;
                            $actionText = $data['action_text'] ?? 'View Details';
                            $type = $data['type'] ?? 'alert';
                        @endphp
                        <div class="p-4 sm:p-5 flex items-start justify-between space-x-4 {{ $isUnread ? 'bg-blue-50/40 border-l-4 border-l-[#0056D2]' : 'hover:bg-slate-50/60' }} transition">
                            <div class="flex items-start space-x-3.5 min-w-0">
                                <div class="p-2.5 rounded-2xl shrink-0 {{ $isUnread ? 'bg-[#0056D2] text-white shadow-xs' : 'bg-slate-100 text-slate-500' }}">
                                    @if(str_contains(strtolower($title), 'order') || str_contains(strtolower($message), 'order'))
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                    @elseif(str_contains(strtolower($title), 'stock') || str_contains(strtolower($message), 'inventory') || str_contains(strtolower($message), 'stock'))
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    @elseif(str_contains(strtolower($title), 'payment') || str_contains(strtolower($message), 'payout') || str_contains(strtolower($message), 'wallet'))
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @elseif(str_contains(strtolower($title), 'return') || str_contains(strtolower($message), 'return'))
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    @else
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center space-x-2 flex-wrap gap-y-1">
                                        <h4 class="text-sm font-bold text-slate-900">
                                            {{ $title }}
                                        </h4>
                                        @if($isUnread)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-blue-100 text-[#0056D2] border border-blue-200">New</span>
                                        @endif
                                    </div>
                                    <p class="text-xs sm:text-[13px] text-slate-600 mt-1 leading-relaxed break-words">
                                        {{ $message }}
                                    </p>
                                    <div class="mt-2.5 flex items-center space-x-4 text-[11px] text-slate-400">
                                        <span class="flex items-center space-x-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span>{{ $n->created_at->diffForHumans() }}</span>
                                        </span>
                                        @if(!empty($actionUrl))
                                            <a href="{{ $actionUrl }}" class="font-extrabold text-[#0056D2] hover:text-[#0044A8] hover:underline flex items-center space-x-1">
                                                <span>{{ $actionText }}</span>
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center space-x-2 shrink-0">
                                @if($isUnread)
                                    <form method="POST" action="{{ route('notifications.read', $n->id) }}">
                                        @csrf
                                        <button type="submit" class="p-2 text-slate-400 hover:text-[#0056D2] rounded-xl hover:bg-blue-50 transition cursor-pointer" title="Mark as Read">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>

        <!-- Tab 2: Channel Preferences & Promotional Consent -->
        <div x-show="activeTab === 'preferences'" class="space-y-6" style="display: none;">
            <form method="POST" action="{{ route('notifications.preferences.update') }}" class="space-y-6">
                @csrf

                <!-- Channels Matrix Card -->
                <div class="bg-white border border-slate-200 rounded-2xl sm:rounded-3xl shadow-xs p-5 sm:p-7 space-y-5">
                    <div class="border-b border-slate-100 pb-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-black uppercase tracking-wider text-slate-900">Delivery Channel Subscriptions</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Configure which channels receive real-time notifications for your store operations.</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider text-[11px]">
                                    <th class="py-3 px-3">Event Category</th>
                                    <th class="py-3 px-3 text-center">In-App</th>
                                    <th class="py-3 px-3 text-center">Email</th>
                                    <th class="py-3 px-3 text-center">SMS</th>
                                    <th class="py-3 px-3 text-center">WhatsApp</th>
                                    <th class="py-3 px-3 text-center">Push</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach(['orders' => 'Order Lifecycle & Shipping', 'account' => 'Account & Settlements', 'security' => 'Security & OTP Verification', 'promotions' => 'Discounts & Seller Growth'] as $catKey => $catLabel)
                                    @php
                                        $p = $preferences[$catKey] ?? null;
                                    @endphp
                                    <tr class="hover:bg-blue-50/20 transition">
                                        <td class="py-4 px-3 font-bold text-slate-900">
                                            {{ $catLabel }}
                                            <div class="text-[11px] font-normal text-slate-400 mt-0.5">
                                                @if($catKey === 'orders') New buyer orders, dispatch deadlines, return requests, delivery updates.
                                                @elseif($catKey === 'security') Login verifications, password changes, sensitive setting updates.
                                                @elseif($catKey === 'account') Weekly payouts, GST tax invoices, account reviews, KYC verification.
                                                @else Seller growth webinars, commission discounts, promotional sale events.
                                                @endif
                                            </div>
                                        </td>
                                        <td class="py-4 px-3 text-center">
                                            <input type="checkbox" name="preferences[{{ $catKey }}][database]" value="1" {{ ($p?->channel_database ?? true) ? 'checked' : '' }} class="w-4 h-4 rounded text-[#0056D2] focus:ring-[#0056D2] border-slate-300 cursor-pointer">
                                        </td>
                                        <td class="py-4 px-3 text-center">
                                            <input type="checkbox" name="preferences[{{ $catKey }}][mail]" value="1" {{ ($p?->channel_mail ?? true) ? 'checked' : '' }} class="w-4 h-4 rounded text-[#0056D2] focus:ring-[#0056D2] border-slate-300 cursor-pointer">
                                        </td>
                                        <td class="py-4 px-3 text-center">
                                            <input type="checkbox" name="preferences[{{ $catKey }}][sms]" value="1" {{ ($p?->channel_sms ?? false) ? 'checked' : '' }} class="w-4 h-4 rounded text-[#0056D2] focus:ring-[#0056D2] border-slate-300 cursor-pointer">
                                        </td>
                                        <td class="py-4 px-3 text-center">
                                            <input type="checkbox" name="preferences[{{ $catKey }}][whatsapp]" value="1" {{ ($p?->channel_whatsapp ?? false) ? 'checked' : '' }} class="w-4 h-4 rounded text-[#0056D2] focus:ring-[#0056D2] border-slate-300 cursor-pointer">
                                        </td>
                                        <td class="py-4 px-3 text-center">
                                            <input type="checkbox" name="preferences[{{ $catKey }}][push]" value="1" {{ ($p?->channel_push ?? true) ? 'checked' : '' }} class="w-4 h-4 rounded text-[#0056D2] focus:ring-[#0056D2] border-slate-300 cursor-pointer">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Promotional & Marketing Consent Guard -->
                <div class="bg-blue-50/60 border border-blue-200 rounded-2xl sm:rounded-3xl p-5 sm:p-6">
                    <div class="flex items-start space-x-3.5">
                        <div class="p-2.5 rounded-xl bg-[#0056D2] text-white mt-0.5 shrink-0 shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-sm font-bold text-slate-900">Seller Growth Campaigns &amp; Marketing Consent</h4>
                            <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                                Under privacy compliance, growth tips, promotional fee discounts, and platform campaign invites are only sent when you opt in. You can change this at any time.
                            </p>

                            <div class="mt-3 flex items-center space-x-3">
                                <input 
                                    type="checkbox" 
                                    id="promotional_consent" 
                                    name="promotional_consent" 
                                    value="1" 
                                    {{ ($preferences['promotions']?->promotional_consent ?? false) ? 'checked' : '' }}
                                    class="w-4 h-4 rounded text-[#0056D2] focus:ring-[#0056D2] border-blue-300 cursor-pointer"
                                >
                                <label for="promotional_consent" class="text-xs font-semibold text-slate-800 cursor-pointer">
                                    I agree to receive seller growth updates, campaign invitations, and platform offers from {{ setting('name', 'OneStall') }}.
                                </label>
                            </div>

                            @if(!empty($preferences['promotions']?->promotional_consent_at))
                                <div class="mt-2 text-[11px] text-emerald-700 font-semibold flex items-center space-x-1">
                                    <span>✓ Consent recorded on {{ $preferences['promotions']->promotional_consent_at->format('M d, Y H:i') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0056D2] hover:bg-[#0044A8] text-white font-extrabold text-xs shadow-sm transition cursor-pointer">
                        Save Communication Preferences
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
