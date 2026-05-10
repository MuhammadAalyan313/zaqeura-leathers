{{-- resources/views/web/checkout.blade.php --}}
@extends('layouts.web')

@section('title', 'Checkout — AURA')

@section('content')

<div x-data="{
    selectedAddress: {{ $addresses->isNotEmpty() ? $addresses->first()->id : 'null' }},
    addingAddress: false,
    processing: false,
}">

{{-- ═══ BREADCRUMB ═══ --}}
<div class="max-w-[1400px] mx-auto px-6 xl:px-10 pt-8 pb-2">
    <nav class="flex items-center gap-2 font-heading text-[10px] tracking-widest uppercase" style="color:rgba(245,243,239,.3)">
        <a href="{{ route('home') }}" class="hover:text-warm transition-colors" style="cursor:none">Home</a>
        <span>›</span>
        <a href="/cart" class="hover:text-warm transition-colors" style="cursor:none">Bag</a>
        <span>›</span>
        <span class="text-warm">Checkout</span>
    </span>
    </nav>
</div>

{{-- ═══ PAGE HEADER ═══ --}}
<div class="max-w-[1400px] mx-auto px-6 xl:px-10 pt-10 pb-8" style="border-bottom:1px solid rgba(245,243,239,.06)">
    <div class="flex items-end justify-between">
        <div>
            <p class="eyebrow">Final Step</p>
            <h1 class="font-display text-[clamp(2rem,4vw,3.5rem)] font-light">
                Secure <em class="italic text-warm">Checkout</em>
            </h1>
        </div>
        {{-- Progress steps --}}
        <div class="hidden lg:flex items-center gap-3">
            @foreach(['Bag','Checkout','Payment','Done'] as $i => $step)
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center font-heading font-bold text-[11px] {{ $i <= 1 ? 'bg-warm text-ink' : 'text-pearl/20' }}"
                         style="{{ $i > 1 ? 'border:1px solid rgba(245,243,239,.12)' : '' }}">
                        @if($i < 1)
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        @else
                            {{ $i + 1 }}
                        @endif
                    </div>
                    <span class="font-heading text-[10px] tracking-widest uppercase {{ $i <= 1 ? 'text-warm' : '' }}" style="{{ $i > 1 ? 'color:rgba(245,243,239,.2)' : '' }}">
                        {{ $step }}
                    </span>
                </div>
                @if(!$loop->last)
                    <div class="w-8 h-px" style="background:rgba(245,243,239,.1)"></div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ═══ VALIDATION ERRORS ═══ --}}
@if($errors->any())
<div class="max-w-[1400px] mx-auto px-6 xl:px-10 pt-6">
    <div class="px-5 py-4" style="background:rgba(232,100,58,.08);border:1px solid rgba(232,100,58,.2)">
        <p class="font-heading font-bold text-[11px] tracking-wider text-ember mb-2 uppercase">Please fix the following:</p>
        @foreach($errors->all() as $error)
            <p class="font-heading text-[11px] tracking-wider text-ember/70 flex items-center gap-2">
                <span>·</span>{{ $error }}
            </p>
        @endforeach
    </div>
</div>
@endif

{{-- ═══ MAIN GRID ═══ --}}
<div class="max-w-[1400px] mx-auto px-6 xl:px-10 py-12">
    <div class="grid lg:grid-cols-3 gap-12 xl:gap-16">

        {{-- ══ LEFT: FORM (2 cols) ══ --}}
        <div class="lg:col-span-2">
            <form action="/checkout/process" method="POST" @submit="processing = true" id="checkout-form">
                @csrf

                {{-- ── SECTION 1: DELIVERY ADDRESS ── --}}
                <div class="mb-10">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-7 h-7 bg-warm rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="font-heading font-bold text-[11px] text-ink">1</span>
                        </div>
                        <h2 class="font-heading font-bold text-[14px] tracking-[.1em] uppercase text-pearl">
                            Delivery Address
                        </h2>
                    </div>

                    {{-- Existing Addresses --}}
                    @if($addresses->isNotEmpty())
                        <div class="space-y-3 mb-6">
                            @foreach($addresses as $address)
                            <label class="block" style="cursor:none">
                                <input type="radio" name="address_id" value="{{ $address->id }}"
                                       x-model="selectedAddress"
                                       class="sr-only"
                                       {{ $loop->first ? 'checked' : '' }}>
                                <div class="p-5 rounded-sm transition-all"
                                     :class="selectedAddress == {{ $address->id }}
                                        ? 'border-warm bg-warm/5'
                                        : 'border-pearl/10 hover:border-pearl/25'"
                                     style="border-width:1px;border-style:solid">
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="flex items-start gap-3 flex-1">
                                            {{-- Radio indicator --}}
                                            <div class="w-4 h-4 rounded-full flex-shrink-0 mt-0.5 flex items-center justify-center transition-all"
                                                 :class="selectedAddress == {{ $address->id }}
                                                    ? 'bg-warm'
                                                    : 'border border-pearl/25'">
                                                <div class="w-1.5 h-1.5 rounded-full bg-ink"
                                                     x-show="selectedAddress == {{ $address->id }}"></div>
                                            </div>
                                            <div class="flex-1">
                                                <div class="flex items-center gap-2 mb-1">
                                                    <p class="font-heading font-bold text-[13px] text-pearl">
                                                        {{ $address->full_name ?? auth()->user()->name }}
                                                    </p>
                                                    @if($address->is_default ?? false)
                                                        <span class="b-new text-[9px] px-2 py-0.5">Default</span>
                                                    @endif
                                                </div>
                                                <p class="font-heading text-[12px] leading-relaxed" style="color:rgba(245,243,239,.5)">
                                                    {{ $address->address_line1 }}
                                                    @if($address->address_line2), {{ $address->address_line2 }}@endif
                                                </p>
                                                <p class="font-heading text-[12px]" style="color:rgba(245,243,239,.5)">
                                                    {{ $address->city }}, {{ $address->state ?? '' }} {{ $address->postal_code ?? '' }}
                                                </p>
                                                @if($address->phone)
                                                <p class="font-heading text-[11px] mt-1 text-warm/60">
                                                    {{ $address->phone }}
                                                </p>
                                                @endif
                                            </div>
                                        </div>
                                        {{-- Delivery estimate --}}
                                        <div class="text-right flex-shrink-0">
                                            <p class="font-heading text-[9px] tracking-widest uppercase text-sage">Est. Delivery</p>
                                            <p class="font-heading text-[11px] text-pearl mt-0.5">3–5 Days</p>
                                        </div>
                                    </div>
                                </div>
                            </label>
                            @endforeach
                        </div>

                        {{-- Add new address toggle --}}
                        <button type="button" @click="addingAddress = !addingAddress"
                                class="btn-g text-sm" style="cursor:none">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                            </svg>
                            <span x-text="addingAddress ? 'Cancel' : 'Add New Address'"></span>
                        </button>

                    @else
                        {{-- No addresses: show form directly --}}
                        <div x-init="addingAddress = true"></div>
                    @endif

                    {{-- New Address Form --}}
                    <div x-show="addingAddress"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 -translate-y-4"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="mt-6 p-6 rounded-sm"
                         style="border:1px solid rgba(245,243,239,.08);background:rgba(245,243,239,.02)">

                        <p class="font-heading font-bold text-[12px] tracking-widest uppercase text-warm mb-5">New Address</p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label class="checkout-label">Full Name</label>
                                <input type="text" name="new_address[full_name]"
                                       value="{{ auth()->user()->name }}"
                                       placeholder="Your full name"
                                       class="checkout-input">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="checkout-label">Phone Number</label>
                                <input type="tel" name="new_address[phone]"
                                       placeholder="+92 300 0000000"
                                       class="checkout-input">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="checkout-label">Address Line 1</label>
                                <input type="text" name="new_address[address_line1]"
                                       placeholder="Street address, house/flat number"
                                       class="checkout-input">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="checkout-label">Address Line 2 <span style="color:rgba(245,243,239,.3)">(Optional)</span></label>
                                <input type="text" name="new_address[address_line2]"
                                       placeholder="Area, landmark"
                                       class="checkout-input">
                            </div>
                            <div>
                                <label class="checkout-label">City</label>
                                <input type="text" name="new_address[city]"
                                       placeholder="Karachi"
                                       class="checkout-input">
                            </div>
                            <div>
                                <label class="checkout-label">Postal Code</label>
                                <input type="text" name="new_address[postal_code]"
                                       placeholder="75500"
                                       class="checkout-input">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="flex items-center gap-3" style="cursor:none">
                                    <input type="checkbox" name="new_address[is_default]" value="1"
                                           class="w-4 h-4 accent-warm">
                                    <span class="font-heading text-[11px] tracking-wider" style="color:rgba(245,243,239,.5)">
                                        Save as default address
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- DIVIDER --}}
                <div class="h-px mb-10" style="background:rgba(245,243,239,.06)"></div>

                {{-- ── SECTION 2: ORDER NOTES ── --}}
                <div class="mb-10">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0" style="border:1px solid rgba(200,184,154,.3)">
                            <span class="font-heading font-bold text-[11px] text-warm">2</span>
                        </div>
                        <h2 class="font-heading font-bold text-[14px] tracking-[.1em] uppercase text-pearl">
                            Order Notes <span class="font-normal" style="color:rgba(245,243,239,.3)">(Optional)</span>
                        </h2>
                    </div>
                    <textarea name="notes" rows="3"
                              placeholder="Any special instructions, gift message, or delivery preferences..."
                              class="checkout-input resize-none"></textarea>
                </div>

                {{-- DIVIDER --}}
                <div class="h-px mb-10" style="background:rgba(245,243,239,.06)"></div>

                {{-- ── SECTION 3: PAYMENT METHOD ── --}}
                <div class="mb-10">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0" style="border:1px solid rgba(200,184,154,.3)">
                            <span class="font-heading font-bold text-[11px] text-warm">3</span>
                        </div>
                        <h2 class="font-heading font-bold text-[14px] tracking-[.1em] uppercase text-pearl">
                            Payment Method
                        </h2>
                    </div>

                    {{-- Stripe Card (only option, auto-selected) --}}
                    <div class="p-5 rounded-sm" style="border:1px solid rgba(200,184,154,.3);background:rgba(200,184,154,.04)">
                        <div class="flex items-center gap-4">
                            <div class="w-4 h-4 rounded-full bg-warm flex items-center justify-center">
                                <div class="w-1.5 h-1.5 rounded-full bg-ink"></div>
                            </div>
                            <div class="flex items-center gap-3 flex-1">
                                <svg class="w-6 h-6 text-warm" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/></svg>
                                <div>
                                    <p class="font-heading font-bold text-[13px] text-pearl">Credit / Debit Card</p>
                                    <p class="font-heading text-[10px] tracking-wider mt-0.5" style="color:rgba(245,243,239,.4)">
                                        Secured by Stripe — 256-bit SSL encryption
                                    </p>
                                </div>
                            </div>
                            {{-- Card logos --}}
                            <div class="hidden sm:flex items-center gap-1.5">
                                @foreach(['VISA','MC','AMEX'] as $card)
                                <span class="glass font-heading font-bold text-[9px] tracking-wider px-2 py-1" style="color:rgba(245,243,239,.4)">{{ $card }}</span>
                                @endforeach
                            </div>
                        </div>
                        <div class="mt-4 pt-4 flex items-center gap-2" style="border-top:1px solid rgba(245,243,239,.06)">
                            <svg class="w-3.5 h-3.5 text-sage" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                            <p class="font-heading text-[10px] tracking-wider text-sage">
                                You'll be redirected to Stripe's secure payment page to complete your purchase.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- ── SUBMIT ── --}}
                <button type="submit"
                        :disabled="processing"
                        class="btn-p w-full justify-center"
                        style="cursor:none;height:60px;font-size:13px">
                    <span x-show="!processing" class="flex items-center gap-3">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                        Place Order & Pay Securely
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </span>
                    <span x-show="processing" class="flex items-center gap-3">
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Redirecting to Stripe...
                    </span>
                </button>

                <p class="font-heading text-[10px] tracking-wider text-center mt-4" style="color:rgba(245,243,239,.2)">
                    By placing your order you agree to our
                    <a href="#" class="text-warm/50 hover:text-warm transition-colors" style="cursor:none">Terms of Service</a>
                    and
                    <a href="#" class="text-warm/50 hover:text-warm transition-colors" style="cursor:none">Privacy Policy</a>
                </p>

            </form>
        </div>

        {{-- ══ RIGHT: ORDER SUMMARY ══ --}}
        <div class="lg:col-span-1">
            <div class="glass-warm p-6 lg:p-8 rounded-sm sticky top-24">
                <h2 class="font-heading font-bold text-[13px] tracking-[.15em] uppercase text-pearl mb-1 pb-4" style="border-bottom:1px solid rgba(245,243,239,.08)">
                    Order Summary
                </h2>
                <p class="font-heading text-[10px] tracking-wider mb-6 pt-1" style="color:rgba(245,243,239,.3)">
                    {{ $cart->items->count() }} {{ Str::plural('item', $cart->items->count()) }} in your bag
                </p>

                {{-- Items list --}}
                <div class="space-y-4 mb-6">
                    @foreach($cart->items as $item)
                    @php
                        $prod   = $item->variant->product ?? null;
                        $img    = $prod?->images->where('is_primary',1)->first() ?? $prod?->images->first();
                        $imgUrl = $img ? asset('storage/'.$img->image_url) : asset('images/placeholder.jpg');
                    @endphp
                    <div class="flex gap-3 items-start">
                        {{-- Item image with qty badge --}}
                        <div class="relative flex-shrink-0">
                            <div class="w-14 h-16 rounded-sm overflow-hidden" style="background:rgba(245,243,239,.05)">
                                <img src="{{ $imgUrl }}" alt="{{ $prod?->name }}"
                                     class="w-full h-full object-cover"
                                     onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                            </div>
                            <span class="absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-warm text-ink font-heading font-bold text-[9px] flex items-center justify-center">
                                {{ $item->quantity }}
                            </span>
                        </div>
                        {{-- Item info --}}
                        <div class="flex-1 min-w-0">
                            <p class="font-heading font-semibold text-[12px] text-pearl truncate leading-tight">
                                {{ $prod?->name ?? 'Item' }}
                            </p>
                            <p class="font-heading text-[10px] tracking-wider mt-0.5" style="color:rgba(245,243,239,.3)">
                                SKU: {{ $item->variant?->sku ?? 'N/A' }}
                            </p>
                        </div>
                        {{-- Price --}}
                        <span class="font-heading font-semibold text-[12px] text-pearl flex-shrink-0">
                            Rs. {{ number_format($item->price_snapshot * $item->quantity, 0) }}
                        </span>
                    </div>
                    @endforeach
                </div>

                {{-- Divider --}}
                <div class="h-px mb-4" style="background:rgba(245,243,239,.06)"></div>

                {{-- Pricing breakdown --}}
                <div class="space-y-2 mb-4">
                    <div class="flex justify-between">
                        <span class="font-heading text-[12px]" style="color:rgba(245,243,239,.4)">Subtotal</span>
                        <span class="font-heading text-[12px] text-pearl">Rs. {{ number_format($total, 0) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-heading text-[12px]" style="color:rgba(245,243,239,.4)">Shipping</span>
                        <span class="font-heading text-[12px] text-sage">
                            {{ $total >= 5000 ? 'Free' : 'Rs. 200' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-heading text-[12px]" style="color:rgba(245,243,239,.4)">Tax</span>
                        <span class="font-heading text-[12px]" style="color:rgba(245,243,239,.4)">Included</span>
                    </div>
                </div>

                {{-- Divider --}}
                <div class="h-px mb-4" style="background:rgba(245,243,239,.08)"></div>

                {{-- Grand total --}}
                <div class="flex justify-between items-center">
                    <span class="font-heading font-bold text-[13px] tracking-widest uppercase text-pearl">Total</span>
                    <span class="font-display text-2xl font-light text-pearl">
                        Rs. {{ number_format($total >= 5000 ? $total : $total + 200, 0) }}
                    </span>
                </div>

                {{-- Stripe badge --}}
                <div class="mt-6 pt-6 flex flex-col items-center gap-2" style="border-top:1px solid rgba(245,243,239,.06)">
                    <div class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-sage" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                        <span class="font-heading text-[10px] tracking-wider text-sage">Secured by Stripe</span>
                    </div>
                    <p class="font-heading text-[9px] tracking-wider text-center" style="color:rgba(245,243,239,.2)">
                        Your payment info is never stored on our servers
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>
</div>

<style>
.checkout-label {
    display: block;
    font-family: 'Syne', sans-serif;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: .15em;
    text-transform: uppercase;
    color: rgba(245,243,239,.4);
    margin-bottom: 8px;
}
.checkout-input {
    width: 100%;
    background: rgba(245,243,239,.04);
    border: 1px solid rgba(245,243,239,.1);
    color: #F5F3EF;
    font-family: 'Inter', sans-serif;
    font-size: 13px;
    padding: 14px 18px;
    outline: none;
    transition: border-color .3s ease, background .3s ease;
    border-radius: 2px;
}
.checkout-input::placeholder { color: rgba(245,243,239,.25); }
.checkout-input:focus { border-color: #C8B89A; background: rgba(200,184,154,.04); }
</style>

@endsection