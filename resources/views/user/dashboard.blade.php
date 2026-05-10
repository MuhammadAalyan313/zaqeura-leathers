{{-- resources/views/web/dashboard.blade.php --}}
@extends('layouts.web')

@section('title', 'My Dashboard — AURA')

@section('content')

<div x-data="{
    activeTab: 'overview',
    editProfile: false,
    changePassword: false,
    addAddress: false,
}" class="min-h-screen">

{{-- ═══ BREADCRUMB ═══ --}}
<div class="max-w-[1400px] mx-auto px-6 xl:px-10 pt-8 pb-2">
    <nav class="flex items-center gap-2 font-heading text-[10px] tracking-widest uppercase" style="color:rgba(245,243,239,.3)">
        <a href="{{ route('home') }}" class="hover:text-warm transition-colors" style="cursor:none">Home</a>
        <span>›</span>
        <span class="text-warm">Dashboard</span>
    </nav>
</div>

{{-- ═══ PAGE HEADER ═══ --}}
<div class="max-w-[1400px] mx-auto px-6 xl:px-10 pt-10 pb-8" style="border-bottom:1px solid rgba(245,243,239,.06)">
    <div class="flex items-end justify-between gap-4">
        <div>
            <p class="eyebrow">Welcome Back</p>
            <h1 class="font-display text-[clamp(2rem,4vw,3.5rem)] font-light">
                {{ $user->name }}'s <em class="italic text-warm">Dashboard</em>
            </h1>
        </div>
        <div class="text-right hidden lg:block">
            <p class="font-heading text-[10px] tracking-widest uppercase" style="color:rgba(245,243,239,.3)">Member Since</p>
            <p class="font-heading font-semibold text-pearl mt-1">{{ $user->created_at->format('M d, Y') }}</p>
        </div>
    </div>
</div>

{{-- ═══ FLASH MESSAGES ═══ --}}
@if(session('success'))
<div class="max-w-[1400px] mx-auto px-6 xl:px-10 pt-6">
    <div class="glass-warm px-5 py-3 flex items-center gap-3">
        <svg class="w-4 h-4 text-sage flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
        <p class="font-heading text-[11px] tracking-wider text-sage">{{ session('success') }}</p>
    </div>
</div>
@endif

{{-- ═══ STATS CARDS ═══ --}}
<section class="max-w-[1400px] mx-auto px-6 xl:px-10 py-12">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

        {{-- Total Orders --}}
        <div class="glass-warm p-6 rounded-sm">
            <div class="flex items-start justify-between mb-3">
                <div class="w-10 h-10 glass flex items-center justify-center rounded-sm">
                    <svg class="w-5 h-5 text-warm" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.566.034-1.08.16-1.539.342m-5.801 0C2.904 3.487 1.5 4.694 1.5 6.108V19.5a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21 19.5V6.108c0-1.414-1.404-2.621-3.022-2.756m-5.801 0h-.075a48.75 48.75 0 0 0-.747.007h-.251m12.945 0c.967.052 1.83.585 2.332 1.39m0 0V3.75m0 13.5V3.75m-3 16.5h.008v.008h-.008v-.008Zm0 0h3.75v-3.75h-3.75v3.75Z"/>
                    </svg>
                </div>
                <span class="font-heading text-[10px] tracking-widest uppercase" style="color:rgba(245,243,239,.25)">Orders</span>
            </div>
            <p class="font-display text-3xl font-light text-pearl mb-1">{{ $totalOrders }}</p>
            <p class="font-heading text-[10px] tracking-wider text-warm">{{ $completedOrders }} completed</p>
        </div>

        {{-- Total Spent --}}
        <div class="glass-warm p-6 rounded-sm">
            <div class="flex items-start justify-between mb-3">
                <div class="w-10 h-10 glass flex items-center justify-center rounded-sm">
                    <svg class="w-5 h-5 text-warm" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3.75-6.75h7.5M12 3a9 9 0 1 1 0 18 9 9 0 0 1 0-18Z"/>
                    </svg>
                </div>
                <span class="font-heading text-[10px] tracking-widest uppercase" style="color:rgba(245,243,239,.25)">Spent</span>
            </div>
            <p class="font-display text-3xl font-light text-pearl mb-1">Rs. {{ number_format($totalSpent, 0) }}</p>
            <p class="font-heading text-[10px] tracking-wider text-sage">Total spent</p>
        </div>

        {{-- Pending Orders --}}
        <div class="glass-warm p-6 rounded-sm">
            <div class="flex items-start justify-between mb-3">
                <div class="w-10 h-10 glass flex items-center justify-center rounded-sm">
                    <svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                </div>
                <span class="font-heading text-[10px] tracking-widest uppercase" style="color:rgba(245,243,239,.25)">Pending</span>
            </div>
            <p class="font-display text-3xl font-light text-pearl mb-1">{{ $pendingOrders }}</p>
            <p class="font-heading text-[10px] tracking-wider text-amber-400">Awaiting fulfillment</p>
        </div>

        {{-- Saved Addresses --}}
        <div class="glass-warm p-6 rounded-sm">
            <div class="flex items-start justify-between mb-3">
                <div class="w-10 h-10 glass flex items-center justify-center rounded-sm">
                    <svg class="w-5 h-5 text-sky" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                    </svg>
                </div>
                <span class="font-heading text-[10px] tracking-widest uppercase" style="color:rgba(245,243,239,.25)">Addresses</span>
            </div>
            <p class="font-display text-3xl font-light text-pearl mb-1">{{ $addresses->count() }}</p>
            <p class="font-heading text-[10px] tracking-wider text-sky">Saved addresses</p>
        </div>

    </div>
</section>

<div class="line max-w-[1400px] mx-auto px-6 xl:px-10"></div>

{{-- ═══ MAIN CONTENT ═══ --}}
<section class="max-w-[1400px] mx-auto px-6 xl:px-10 py-12">

    {{-- TAB NAVIGATION --}}
    <div class="flex gap-0 mb-8 overflow-x-auto" style="border-bottom:1px solid rgba(245,243,239,.08)">
        @foreach(['overview' => 'Overview','orders' => 'Orders','profile' => 'Profile','addresses' => 'Addresses'] as $k => $label)
        <button
            @click="activeTab = '{{ $k }}'"
            :class="activeTab === '{{ $k }}'
                ? 'text-warm border-b-warm'
                : 'text-pearl/30 hover:text-pearl/60'"
            class="font-heading font-semibold text-[11px] tracking-[.15em] uppercase px-6 py-4 border-b-2 border-transparent transition-all whitespace-nowrap"
            style="cursor:none;margin-bottom:-1px">
            {{ $label }}
        </button>
        @endforeach
    </div>

    {{-- ════ OVERVIEW TAB ════ --}}
    <div x-show="activeTab === 'overview'" x-transition>
        <div class="grid lg:grid-cols-3 gap-8">

            {{-- Recent Orders --}}
            <div class="lg:col-span-2">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-heading font-bold text-[14px] tracking-[.1em] uppercase text-pearl">Recent Orders</h2>
                    <a href="#" @click.prevent="activeTab = 'orders'" class="btn-g text-warm/60 hover:text-warm" style="cursor:none">
                        View All
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>

                <div class="space-y-0">
                    @forelse($recentOrders as $order)
                    <div class="p-5 rounded-sm border-b" style="border-color:rgba(245,243,239,.06)">
                        <div class="flex items-start justify-between gap-4 mb-3">
                            <div>
                                <p class="font-heading font-bold text-[12px] text-pearl">
                                    Order #{{ $order->order_number }}
                                </p>
                                <p class="font-heading text-[10px] tracking-wider mt-1" style="color:rgba(245,243,239,.3)">
                                    {{ $order->created_at->format('M d, Y') }}
                                </p>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="font-heading font-bold text-pearl">Rs. {{ number_format($order->grand_total, 0) }}</p>
                                <div class="flex items-center gap-2 mt-1 justify-end">
                                    {{-- Status badge --}}
                                    <span class="font-heading text-[9px] tracking-widest uppercase px-2 py-1 rounded-sm" 
                                          style="background:{{ $order->payment_status === 'paid' ? 'rgba(123,158,135,.15);color:#7B9E87' : 'rgba(232,100,58,.15);color:#E8643A' }}">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                    <span class="font-heading text-[9px] tracking-widest uppercase px-2 py-1 rounded-sm" 
                                          style="background:rgba(245,243,239,.06);color:rgba(245,243,239,.4)">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Items summary --}}
                        <div class="flex items-center gap-3 mb-3 flex-wrap">
                            @foreach($order->items->take(3) as $item)
                            <div class="w-12 h-12 overflow-hidden rounded-sm" style="background:rgba(245,243,239,.05)">
                                @php
                                    $img = $item->variant->product->images->where('is_primary', 1)->first()
                                        ?? $item->variant->product->images->first();
                                @endphp
                                <img src="{{ $img ? asset('storage/'.$img->image_url) : asset('images/placeholder.jpg') }}"
                                     class="w-full h-full object-cover"
                                     onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                            </div>
                            @endforeach
                            @if($order->items->count() > 3)
                            <div class="w-12 h-12 rounded-sm flex items-center justify-center font-heading font-bold text-[11px]" style="background:rgba(245,243,239,.05)">
                                +{{ $order->items->count() - 3 }}
                            </div>
                            @endif
                        </div>

                        <a href="#" class="btn-g text-[9px]" style="cursor:none">
                            View Details
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                    @empty
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 mx-auto mb-4" style="color:rgba(245,243,239,.1)" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m0 0C5.306 7.693 3.75 8.9 3.75 10.5m0 0v6.375c0 2.278 3.694 4.125 8.25 4.125s8.25-1.847 8.25-4.125v-6.375m0 0c1.556-.667 3.111-1.363 3.75-2.25"/>
                        </svg>
                        <p class="font-heading text-[12px] tracking-wider" style="color:rgba(245,243,239,.25)">No recent orders</p>
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Quick Actions --}}
            <div class="lg:col-span-1">
                <div class="glass-warm p-6 rounded-sm sticky top-24">
                    <h3 class="font-heading font-bold text-[12px] tracking-[.15em] uppercase text-pearl mb-4 pb-4" style="border-bottom:1px solid rgba(245,243,239,.08)">
                        Quick Actions
                    </h3>

                    <div class="space-y-2">
                        <button @click="activeTab = 'orders'" class="w-full text-left py-3 px-4 rounded-sm transition-all" style="border:1px solid rgba(245,243,239,.08);cursor:none" @mouseover="$el.style.borderColor='rgba(200,184,154,.3)'" @mouseout="$el.style.borderColor='rgba(245,243,239,.08)'">
                            <p class="font-heading font-semibold text-[11px] text-pearl">View All Orders</p>
                            <p class="font-heading text-[9px] tracking-wider mt-1" style="color:rgba(245,243,239,.3)">Manage your purchases</p>
                        </button>

                        <button @click="activeTab = 'addresses'" class="w-full text-left py-3 px-4 rounded-sm transition-all" style="border:1px solid rgba(245,243,239,.08);cursor:none" @mouseover="$el.style.borderColor='rgba(200,184,154,.3)'" @mouseout="$el.style.borderColor='rgba(245,243,239,.08)'">
                            <p class="font-heading font-semibold text-[11px] text-pearl">Manage Addresses</p>
                            <p class="font-heading text-[9px] tracking-wider mt-1" style="color:rgba(245,243,239,.3)">{{ $addresses->count() }} saved</p>
                        </button>

                        <button @click="activeTab = 'profile'" class="w-full text-left py-3 px-4 rounded-sm transition-all" style="border:1px solid rgba(245,243,239,.08);cursor:none" @mouseover="$el.style.borderColor='rgba(200,184,154,.3)'" @mouseout="$el.style.borderColor='rgba(245,243,239,.08)'">
                            <p class="font-heading font-semibold text-[11px] text-pearl">Edit Profile</p>
                            <p class="font-heading text-[9px] tracking-wider mt-1" style="color:rgba(245,243,239,.3)">Update account info</p>
                        </button>

                        <a href="{{ route('home') }}" class="w-full block py-3 px-4 rounded-sm text-center transition-all" style="border:1px solid rgba(245,243,239,.08);cursor:none" @mouseover="$el.style.borderColor='rgba(200,184,154,.3)'" @mouseout="$el.style.borderColor='rgba(245,243,239,.08)'">
                            <p class="font-heading font-semibold text-[11px] text-warm">Continue Shopping</p>
                            <p class="font-heading text-[9px] tracking-wider mt-1" style="color:rgba(200,184,154,.5)">Explore AURA</p>
                        </a>
                        <a href="{{ route('checkout.index') }}" class="w-full block py-3 px-4 rounded-sm text-center transition-all" style="border:1px solid rgba(245,243,239,.08);cursor:none" @mouseover="$el.style.borderColor='rgba(200,184,154,.3)'" @mouseout="$el.style.borderColor='rgba(245,243,239,.08)'">
                            <p class="font-heading font-semibold text-[11px] text-warm">Checkout</p>
                            <p class="font-heading text-[9px] tracking-wider mt-1" style="color:rgba(200,184,154,.5)">Explore AURA</p>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ════ ORDERS TAB ════ --}}
    <div x-show="activeTab === 'orders'" x-transition>
        <h2 class="font-heading font-bold text-[14px] tracking-[.1em] uppercase text-pearl mb-6">All Orders</h2>

        <div class="space-y-0">
            @forelse($orders as $order)
            <div class="p-6 rounded-sm border-b" style="border-color:rgba(245,243,239,.06)">
                <div class="grid lg:grid-cols-4 gap-6 items-start">
                    {{-- Order info --}}
                    <div>
                        <p class="font-heading font-bold text-[12px] text-pearl mb-1">Order #{{ $order->order_number }}</p>
                        <p class="font-heading text-[10px] tracking-wider mb-3" style="color:rgba(245,243,239,.3)">{{ $order->created_at->format('M d, Y \a\t h:i A') }}</p>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-heading text-[9px] tracking-widest uppercase px-2 py-1 rounded-sm" 
                                  style="background:{{ $order->payment_status === 'paid' ? 'rgba(123,158,135,.15);color:#7B9E87' : 'rgba(232,100,58,.15);color:#E8643A' }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                            <span class="font-heading text-[9px] tracking-widest uppercase px-2 py-1 rounded-sm" 
                                  style="background:rgba(245,243,239,.06);color:rgba(245,243,239,.4)">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>

                    {{-- Items --}}
                    <div>
                        <p class="font-heading text-[10px] tracking-widest uppercase mb-2" style="color:rgba(245,243,239,.3)">Items</p>
                        @foreach($order->items->take(2) as $item)
                        <p class="font-heading text-[11px] text-pearl mb-1">
                            {{ Str::limit($item->variant->product->name, 30) }} × {{ $item->quantity }}
                        </p>
                        @endforeach
                        @if($order->items->count() > 2)
                        <p class="font-heading text-[10px] text-warm mt-1">+{{ $order->items->count() - 2 }} more</p>
                        @endif
                    </div>

                    {{-- Shipping --}}
                    <div>
                        <p class="font-heading text-[10px] tracking-widest uppercase mb-2" style="color:rgba(245,243,239,.3)">Shipping To</p>
                        <p class="font-heading text-[11px] text-pearl leading-tight">
                            {{ $order->address?->full_name }}<br>
                            {{ $order->address?->city }}, {{ $order->address?->state ?? '' }}
                        </p>
                    </div>

                    {{-- Total --}}
                    <div class="text-right">
                        <p class="font-heading text-[10px] tracking-widest uppercase mb-2" style="color:rgba(245,243,239,.3)">Total</p>
                        <p class="font-display text-2xl font-light text-warm mb-3">Rs. {{ number_format($order->grand_total, 0) }}</p>
                        <a href="#" class="btn-g text-[9px]" style="cursor:none">
                            Details
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-20">
                <svg class="w-24 h-24 mx-auto mb-6" style="color:rgba(245,243,239,.08)" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width=".5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m0 0C5.306 7.693 3.75 8.9 3.75 10.5m0 0v6.375c0 2.278 3.694 4.125 8.25 4.125s8.25-1.847 8.25-4.125v-6.375m0 0c1.556-.667 3.111-1.363 3.75-2.25"/>
                </svg>
                <p class="font-heading text-[13px] tracking-wider" style="color:rgba(245,243,239,.25)">No orders yet</p>
                <a href="{{ route('products.index') }}" class="btn-p mt-6" style="cursor:none">
                    Start Shopping
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($orders->hasPages())
        <div class="flex justify-center mt-8">
            {{ $orders->links() }}
        </div>
        @endif
    </div>

    {{-- ════ PROFILE TAB ════ --}}
    <div x-show="activeTab === 'profile'" x-transition>
        <div class="grid lg:grid-cols-2 gap-12 max-w-3xl">

            {{-- Edit Profile Form --}}
            <div>
                <h2 class="font-heading font-bold text-[14px] tracking-[.1em] uppercase text-pearl mb-6">Personal Information</h2>

                <form action="{{ route('dashboard.profile.update') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label class="checkout-label">Full Name</label>
                        <input type="text" name="name" value="{{ $user->name }}"
                               class="checkout-input" required>
                        @error('name')<span class="text-ember text-[10px] mt-1">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label class="checkout-label">Email Address</label>
                        <input type="email" name="email" value="{{ $user->email }}"
                               class="checkout-input" required>
                        @error('email')<span class="text-ember text-[10px] mt-1">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label class="checkout-label">Phone Number</label>
                        <input type="tel" name="phone" value="{{ $user->phone }}"
                               class="checkout-input">
                        @error('phone')<span class="text-ember text-[10px] mt-1">{{ $message }}</span>@enderror
                    </div>

                    <button type="submit" class="btn-p mt-6" style="cursor:none">
                        Save Changes
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </button>
                </form>
            </div>

            {{-- Change Password Form --}}
            <div>
                <h2 class="font-heading font-bold text-[14px] tracking-[.1em] uppercase text-pearl mb-6">Change Password</h2>

                <form action="{{ route('dashboard.password.update') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label class="checkout-label">Current Password</label>
                        <input type="password" name="current_password"
                               class="checkout-input" required>
                        @error('current_password')<span class="text-ember text-[10px] mt-1">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label class="checkout-label">New Password</label>
                        <input type="password" name="password"
                               class="checkout-input" required>
                        @error('password')<span class="text-ember text-[10px] mt-1">{{ $message }}</span>@enderror
                    </div>

                    <div>
                        <label class="checkout-label">Confirm Password</label>
                        <input type="password" name="password_confirmation"
                               class="checkout-input" required>
                    </div>

                    <button type="submit" class="btn-p mt-6" style="cursor:none">
                        Update Password
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </button>
                </form>
            </div>

        </div>
    </div>

    {{-- ════ ADDRESSES TAB ════ --}}
    <div x-show="activeTab === 'addresses'" x-transition>
        <div class="flex items-center justify-between mb-6">
            <h2 class="font-heading font-bold text-[14px] tracking-[.1em] uppercase text-pearl">Saved Addresses</h2>
            <button @click="addAddress = !addAddress" class="btn-g" style="cursor:none">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Add Address
            </button>
        </div>

        {{-- Add Address Form --}}
        <div x-show="addAddress" x-transition class="p-6 mb-8 rounded-sm" style="border:1px solid rgba(245,243,239,.08);background:rgba(245,243,239,.02)">
            <form action="{{ route('dashboard.address.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="checkout-label">Full Name</label>
                        <input type="text" name="full_name" placeholder="Your full name" class="checkout-input" required>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="checkout-label">Phone Number</label>
                        <input type="tel" name="phone" placeholder="+92 300 0000000" class="checkout-input" required>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="checkout-label">Address Line 1</label>
                        <input type="text" name="address_line1" placeholder="Street address" class="checkout-input" required>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="checkout-label">Address Line 2 <span style="color:rgba(245,243,239,.3)">(Optional)</span></label>
                        <input type="text" name="address_line2" placeholder="Area, landmark" class="checkout-input">
                    </div>
                    <div>
                        <label class="checkout-label">City</label>
                        <input type="text" name="city" placeholder="Karachi" class="checkout-input" required>
                    </div>
                    <div>
                        <label class="checkout-label">Postal Code</label>
                        <input type="text" name="postal_code" placeholder="75500" class="checkout-input">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="flex items-center gap-3" style="cursor:none">
                            <input type="checkbox" name="is_default" value="1" class="w-4 h-4 accent-warm">
                            <span class="font-heading text-[11px] tracking-wider" style="color:rgba(245,243,239,.5)">Set as default address</span>
                        </label>
                    </div>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="btn-p" style="cursor:none">Save Address</button>
                    <button type="button" @click="addAddress = false" class="btn-s" style="cursor:none">Cancel</button>
                </div>
            </form>
        </div>

        {{-- Addresses Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            @forelse($addresses as $address)
            <div class="p-6 rounded-sm" style="border:1px solid rgba(245,243,239,.08)">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <p class="font-heading font-bold text-[12px] text-pearl">{{ $address->full_name }}</p>
                        @if($address->is_default)
                        <span class="b-new text-[9px] mt-2">Default</span>
                        @endif
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('dashboard.address.edit', $address->id) }}" class="text-warm/60 hover:text-warm transition-colors" style="cursor:none">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                        </a>
                        <form action="{{ route('dashboard.address.delete', $address->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this address?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-ember/40 hover:text-ember transition-colors" style="cursor:none">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
                <p class="font-heading text-[11px] text-pearl/70 leading-relaxed">
                    {{ $address->address_line1 }}
                    @if($address->address_line2), {{ $address->address_line2 }}@endif<br>
                    {{ $address->city }}, {{ $address->state ?? '' }} {{ $address->postal_code ?? '' }}
                </p>
                @if($address->phone)
                <p class="font-heading text-[11px] text-warm mt-2">{{ $address->phone }}</p>
                @endif
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <svg class="w-16 h-16 mx-auto mb-4" style="color:rgba(245,243,239,.1)" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                </svg>
                <p class="font-heading text-[12px] tracking-wider" style="color:rgba(245,243,239,.25)">No saved addresses</p>
                <button @click="addAddress = true" class="btn-p mt-6" style="cursor:none">Add Your First Address</button>
            </div>
            @endforelse
        </div>
    </div>

</section>

</div>


@endsection