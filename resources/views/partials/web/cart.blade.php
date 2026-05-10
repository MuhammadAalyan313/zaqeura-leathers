{{-- resources/views/web/cart.blade.php --}}
@extends('layouts.web')

@section('title', 'Your Bag — AURA')

@section('content')

<div x-data="{
    cartCount: {{ $cart->items->count() }},
    removing: null,
    updating: null,

    async removeItem(id) {
        this.removing = id;
        try {
            const res = await fetch('/cart/remove/' + id, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json'
                }
            });
            if (res.ok) {
                document.getElementById('cart-item-' + id).remove();
                this.cartCount = Math.max(0, this.cartCount - 1);
                if (this.cartCount === 0) window.location.reload();
            }
        } catch(e) { console.error(e); }
        this.removing = null;
    },

    async updateQty(id, qty) {
        if (qty < 1) return;
        this.updating = id;
        try {
            const res = await fetch('/cart/update/' + id, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ quantity: qty })
            });
            const data = await res.json();
            if (data.total !== undefined) {
                document.getElementById('cart-total').textContent = 'Rs. ' + parseFloat(data.total).toLocaleString();
            }
        } catch(e) { console.error(e); }
        this.updating = null;
    },

    async clearCart() {
        const res = await fetch('/cart/clear', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'Accept': 'application/json'
            }
        });
        if (res.ok) window.location.reload();
    }
}">

{{-- ═══ BREADCRUMB ═══ --}}
<div class="max-w-[1400px] mx-auto px-6 xl:px-10 pt-8 pb-2">
    <nav class="flex items-center gap-2 font-heading text-[10px] tracking-widest uppercase" style="color:rgba(245,243,239,.3)">
        <a href="{{ route('home') }}" class="hover:text-warm transition-colors" style="cursor:none">Home</a>
        <span>›</span>
        <span class="text-warm">Your Bag</span>
    </nav>
</div>

{{-- ═══ FLASH MESSAGES ═══ --}}
@if(session('success'))
<div class="max-w-[1400px] mx-auto px-6 xl:px-10 pt-4">
    <div class="glass-warm px-5 py-3 flex items-center gap-3">
        <svg class="w-4 h-4 text-sage flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
        <p class="font-heading text-[11px] tracking-wider text-sage">{{ session('success') }}</p>
    </div>
</div>
@endif

@if(session('error'))
<div class="max-w-[1400px] mx-auto px-6 xl:px-10 pt-4">
    <div class="px-5 py-3 flex items-center gap-3" style="background:rgba(232,100,58,.08);border:1px solid rgba(232,100,58,.2)">
        <svg class="w-4 h-4 text-ember flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
        <p class="font-heading text-[11px] tracking-wider text-ember">{{ session('error') }}</p>
    </div>
</div>
@endif

{{-- ═══ PAGE HEADER ═══ --}}
<div class="max-w-[1400px] mx-auto px-6 xl:px-10 pt-12 pb-8" style="border-bottom:1px solid rgba(245,243,239,.06)">
    <div class="flex items-end justify-between">
        <div>
            <p class="eyebrow">Shopping</p>
            <h1 class="font-display text-[clamp(2rem,4vw,3.5rem)] font-light">
                Your <em class="italic text-warm">Bag</em>
                @if($cart->items->count() > 0)
                    <span class="font-heading text-xl font-normal ml-3" style="color:rgba(245,243,239,.25)">({{ $cart->items->count() }} {{ Str::plural('item', $cart->items->count()) }})</span>
                @endif
            </h1>
        </div>
        @if($cart->items->count() > 0)
        <button @click="clearCart()" class="btn-g text-ember/60 hover:text-ember" style="cursor:none">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
            Clear Bag
        </button>
        @endif
    </div>
</div>

{{-- ═══ MAIN CONTENT ═══ --}}
<div class="max-w-[1400px] mx-auto px-6 xl:px-10 py-12">

    {{-- EMPTY CART --}}
    @if($cart->items->isEmpty())
    <div class="flex flex-col items-center justify-center py-32 text-center">
        <div class="w-24 h-24 glass-warm flex items-center justify-center rounded-full mb-8" style="color:rgba(200,184,154,.4)">
            <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
            </svg>
        </div>
        <h2 class="font-display text-3xl font-light text-pearl mb-3">Your bag is empty</h2>
        <p class="font-heading text-[12px] tracking-widest uppercase mb-10" style="color:rgba(245,243,239,.3)">Looks like you haven't added anything yet</p>
        <a href="{{ route('products.index') }}" class="btn-p" style="cursor:none">
            Start Shopping
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
        </a>
    </div>

    {{-- CART WITH ITEMS --}}
    @else
    <div class="grid lg:grid-cols-3 gap-12 xl:gap-16">

        {{-- ══ LEFT: CART ITEMS ══ --}}
        <div class="lg:col-span-2 space-y-0">

            {{-- Column Headers --}}
            <div class="hidden lg:grid grid-cols-12 gap-4 pb-4 mb-2" style="border-bottom:1px solid rgba(245,243,239,.06)">
                <div class="col-span-6"><span class="font-heading text-[10px] tracking-[.2em] uppercase" style="color:rgba(245,243,239,.25)">Product</span></div>
                <div class="col-span-2 text-center"><span class="font-heading text-[10px] tracking-[.2em] uppercase" style="color:rgba(245,243,239,.25)">Price</span></div>
                <div class="col-span-2 text-center"><span class="font-heading text-[10px] tracking-[.2em] uppercase" style="color:rgba(245,243,239,.25)">Qty</span></div>
                <div class="col-span-2 text-right"><span class="font-heading text-[10px] tracking-[.2em] uppercase" style="color:rgba(245,243,239,.25)">Total</span></div>
            </div>

            {{-- Cart Items --}}
            @foreach($cart->items as $item)
            @php
                $product    = $item->variant->product ?? null;
                $variant    = $item->variant ?? null;
                $image      = $product?->images->where('is_primary',1)->first() ?? $product?->images->first();
                $imageUrl   = $image ? asset('storage/'.$image->image_url) : asset('images/placeholder.jpg');
                $itemTotal  = $item->price_snapshot * $item->quantity;
            @endphp

            <div id="cart-item-{{ $item->id }}"
                 class="grid grid-cols-12 gap-4 items-center py-6"
                 style="border-bottom:1px solid rgba(245,243,239,.05)"
                 x-data="{ qty: {{ $item->quantity }} }">

                {{-- Image + Name --}}
                <div class="col-span-12 lg:col-span-6 flex gap-4 items-center">
                    {{-- Product Image --}}
                    <div class="w-20 h-24 lg:w-24 lg:h-28 flex-shrink-0 overflow-hidden rounded-sm" style="background:rgba(245,243,239,.03)">
                        <img src="{{ $imageUrl }}" alt="{{ $product?->name }}"
                             class="w-full h-full object-cover"
                             onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                    </div>

                    {{-- Product Details --}}
                    <div class="flex-1 min-w-0">
                        <p class="font-heading text-[10px] tracking-widest uppercase mb-1" style="color:rgba(245,243,239,.3)">
                            {{ $product?->category?->name ?? 'N/A' }}
                        </p>
                        <h3 class="font-heading font-semibold text-[14px] text-pearl leading-tight mb-1 truncate">
                            {{ $product?->name ?? 'Product Unavailable' }}
                        </h3>
                        <p class="font-heading text-[11px] tracking-wider" style="color:rgba(245,243,239,.35)">
                            SKU: {{ $variant?->sku ?? 'N/A' }}
                        </p>
                        <p class="font-heading text-[11px] text-warm mt-1">
                            Rs. {{ number_format($item->price_snapshot, 0) }} each
                        </p>

                        {{-- Mobile: Remove --}}
                        <button
                            @click="removeItem({{ $item->id }})"
                            :disabled="removing === {{ $item->id }}"
                            class="lg:hidden mt-2 font-heading text-[10px] tracking-widest uppercase transition-colors flex items-center gap-1"
                            style="color:rgba(232,100,58,.5);cursor:none">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            <span x-text="removing === {{ $item->id }} ? 'Removing...' : 'Remove'"></span>
                        </button>
                    </div>
                </div>

                {{-- Unit Price --}}
                <div class="hidden lg:flex col-span-2 justify-center">
                    <span class="font-heading font-semibold text-sm text-pearl">
                        Rs. {{ number_format($item->price_snapshot, 0) }}
                    </span>
                </div>

                {{-- Qty Stepper --}}
                <div class="col-span-7 lg:col-span-2 flex justify-start lg:justify-center">
                    <div class="flex items-center glass h-10" style="width:110px">
                        <button
                            @click="if(qty > 1){ qty--; updateQty({{ $item->id }}, qty); }"
                            class="flex-1 h-full flex items-center justify-center transition-colors"
                            style="color:rgba(245,243,239,.4);cursor:none">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/></svg>
                        </button>
                        <span class="font-heading font-bold text-sm text-pearl w-8 text-center" x-text="qty"></span>
                        <button
                            @click="qty++; updateQty({{ $item->id }}, qty)"
                            class="flex-1 h-full flex items-center justify-center transition-colors"
                            style="color:rgba(245,243,239,.4);cursor:none">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        </button>
                    </div>
                </div>

                {{-- Line Total + Remove --}}
                <div class="col-span-5 lg:col-span-2 flex items-center justify-end gap-3">
                    <span class="font-heading font-bold text-sm text-pearl">
                        Rs. {{ number_format($itemTotal, 0) }}
                    </span>
                    <button
                        @click="removeItem({{ $item->id }})"
                        :disabled="removing === {{ $item->id }}"
                        class="hidden lg:flex w-7 h-7 items-center justify-center rounded-full transition-all"
                        style="color:rgba(245,243,239,.2);border:1px solid rgba(245,243,239,.08);cursor:none"
                        x-bind:class="removing === {{ $item->id }} ? 'opacity-50' : 'hover:border-ember/40 hover:text-ember'">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

            </div>
            @endforeach

            {{-- Continue Shopping --}}
            <div class="pt-6">
                <a href="{{ route('products.index') }}" class="btn-g" style="cursor:none">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
                    Continue Shopping
                </a>
            </div>
        </div>

        {{-- ══ RIGHT: ORDER SUMMARY ══ --}}
        <div class="lg:col-span-1">
            <div class="glass-warm p-6 lg:p-8 rounded-sm sticky top-24">
                <h2 class="font-heading font-bold text-[13px] tracking-[.15em] uppercase text-pearl mb-6 pb-4" style="border-bottom:1px solid rgba(245,243,239,.08)">
                    Order Summary
                </h2>

                {{-- Line items summary --}}
                <div class="space-y-3 mb-6">
                    @foreach($cart->items as $item)
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-heading text-[12px] text-pearl/50 truncate flex-1">
                            {{ $item->variant->product->name ?? 'Item' }}
                            <span class="text-pearl/30">× {{ $item->quantity }}</span>
                        </span>
                        <span class="font-heading font-semibold text-[12px] text-pearl flex-shrink-0">
                            Rs. {{ number_format($item->price_snapshot * $item->quantity, 0) }}
                        </span>
                    </div>
                    @endforeach
                </div>

                {{-- Divider --}}
                <div class="h-px mb-4" style="background:rgba(245,243,239,.06)"></div>

                {{-- Subtotal --}}
                <div class="flex justify-between mb-2">
                    <span class="font-heading text-[12px] tracking-wider" style="color:rgba(245,243,239,.4)">Subtotal</span>
                    <span class="font-heading text-[13px] text-pearl">Rs. {{ number_format($total, 0) }}</span>
                </div>

                {{-- Shipping --}}
                <div class="flex justify-between mb-2">
                    <span class="font-heading text-[12px] tracking-wider" style="color:rgba(245,243,239,.4)">Shipping</span>
                    <span class="font-heading text-[12px] text-sage">
                        {{ $total >= 5000 ? 'Free' : 'Rs. 200' }}
                    </span>
                </div>

                {{-- Divider --}}
                <div class="h-px my-4" style="background:rgba(245,243,239,.08)"></div>

                {{-- Grand Total --}}
                <div class="flex justify-between items-end mb-8">
                    <span class="font-heading font-bold text-[13px] tracking-widest uppercase text-pearl">Total</span>
                    <div class="text-right">
                        <span id="cart-total" class="font-display text-3xl font-light text-pearl">
                            Rs. {{ number_format($total >= 5000 ? $total : $total + 200, 0) }}
                        </span>
                        <p class="font-heading text-[9px] tracking-widest uppercase mt-1" style="color:rgba(245,243,239,.25)">
                            Incl. all taxes
                        </p>
                    </div>
                </div>

                {{-- Free shipping notice --}}
                @if($total < 5000)
                <div class="mb-6 p-3 rounded-sm" style="background:rgba(123,158,135,.08);border:1px solid rgba(123,158,135,.15)">
                    <p class="font-heading text-[10px] tracking-wider text-sage">
                        Add Rs. {{ number_format(5000 - $total, 0) }} more for free shipping!
                    </p>
                </div>
                @else
                <div class="mb-6 p-3 rounded-sm" style="background:rgba(123,158,135,.08);border:1px solid rgba(123,158,135,.15)">
                    <p class="font-heading text-[10px] tracking-wider text-sage flex items-center gap-2">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                        You qualify for free shipping!
                    </p>
                </div>
                @endif

                {{-- Checkout Button --}}
                @auth
                    <a href="/checkout" class="btn-p w-full justify-center" style="cursor:none">
                        Proceed to Checkout
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}?redirect=/checkout" class="btn-p w-full justify-center" style="cursor:none">
                        Login to Checkout
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75"/></svg>
                    </a>
                    <p class="font-heading text-[10px] tracking-wider text-center mt-3" style="color:rgba(245,243,239,.25)">
                        You must be logged in to checkout
                    </p>
                @endauth

                {{-- Secure payment icons --}}
                <div class="flex items-center justify-center gap-2 mt-5">
                    <svg class="w-3.5 h-3.5" style="color:rgba(245,243,239,.2)" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                    <span class="font-heading text-[9px] tracking-widest uppercase" style="color:rgba(245,243,239,.2)">Secured by SSL</span>
                    @foreach(['VISA','MC','Jazz','Easy'] as $p)
                    <span class="glass font-heading font-bold text-[8px] tracking-wider px-1.5 py-0.5" style="color:rgba(245,243,239,.3)">{{ $p }}</span>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
    @endif

</div>
</div>

@endsection