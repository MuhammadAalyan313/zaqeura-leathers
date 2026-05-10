{{-- resources/views/web/product-view.blade.php --}}
@extends('layouts.web')

@section('title', $product->name . ' — AURA')

@section('content')

<div x-data="{
    cart: false, cartN: 3, menu: false, search: false,
    toast: false, toastMsg: '',
    fire(m) { this.toastMsg = m; this.toast = true; setTimeout(() => this.toast = false, 2800); },

    {{-- Product view state --}}
    activeImage: 0,
    selectedVariant: 0,
    qty: 1,
    tab: 'description',

    increaseQty() { if(this.qty < 10) this.qty++; },
    decreaseQty() { if(this.qty > 1) this.qty--; },

addToCart() {
    let item = {
        id: {{ $product->id }},
        product_name: @js($product->name),
        price: {{ $selectedVar->price ?? 0 }},
        quantity: this.qty,
        sku: @js($selectedVar->sku ?? ''),
        product_image: @js($primaryImg->image_url ?? null),
    };

    this.$store.cart.add(item);   

    this.fire('Added to bag ✦');
},
    addToWishlist() {
        this.fire('Saved to wishlist ♡');
    }
}">

{{-- Toast --}}
<div x-show="toast"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-4"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-end="opacity-0"
     class="fixed bottom-8 left-1/2 -translate-x-1/2 z-[9000] glass-warm px-6 py-3 font-heading font-semibold text-[11px] tracking-widest uppercase text-warm pointer-events-none whitespace-nowrap"
     x-text="toastMsg"></div>

{{-- ═══ BREADCRUMB ═══ --}}
<div class="max-w-[1400px] mx-auto px-6 xl:px-10 pt-8 pb-2">
    <nav class="flex items-center gap-2 font-heading text-[10px] tracking-widest uppercase" style="color:rgba(245,243,239,.3)">
        <a href="{{ route('home') }}" class="hover:text-warm transition-colors" style="cursor:none">Home</a>
        <span>›</span>
        <a href="{{ route('products.index') }}" class="hover:text-warm transition-colors" style="cursor:none">Products</a>
        @if($product->category)
            <span>›</span>
            <a href="{{ route('categories.show', $product->category->slug) }}" class="hover:text-warm transition-colors" style="cursor:none">
                {{ $product->category->name }}
            </a>
        @endif
        <span>›</span>
        <span class="text-warm">{{ $product->name }}</span>
    </nav>
</div>

{{-- ═══ MAIN PRODUCT SECTION ═══ --}}
<section class="max-w-[1400px] mx-auto px-6 xl:px-10 py-12">
    <div class="grid lg:grid-cols-2 gap-12 xl:gap-20">

        {{-- ════ LEFT: IMAGE GALLERY ════ --}}
        <div class="flex flex-col gap-4">

            {{-- Main Image --}}
            @php
                $images = $product->images;
                $hasImages = $images->isNotEmpty();
                $primaryImg = $images->where('is_primary', 1)->first() ?? $images->first();
            @endphp

            <div class="relative rounded-sm overflow-hidden" style="aspect-ratio:4/5;background:rgba(245,243,239,.03)">

                @if($hasImages)
                    @foreach($images as $idx => $img)
                        <img
                            src="{{ asset('storage/'.$img->image_url) }}"
                            alt="{{ $img->alt_text ?? $product->name }}"
                            class="absolute inset-0 w-full h-full object-cover transition-opacity duration-500"
                            :class="activeImage === {{ $idx }} ? 'opacity-100' : 'opacity-0'"
                            onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                    @endforeach
                @else
                    <div class="absolute inset-0 flex flex-col items-center justify-center" style="color:rgba(245,243,239,.1)">
                        <svg class="w-24 h-24 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width=".5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                        </svg>
                        <p class="font-heading text-[10px] tracking-widest uppercase">No Image Available</p>
                    </div>
                @endif

                {{-- Badge overlay --}}
                @php
                    $variant = $product->productVariants->where('status','active')->first()
                               ?? $product->productVariants->first();
                    $isNew   = $product->created_at->diffInDays(now()) <= 30;
                    $isOnSale = $variant && $variant->compare_price && $variant->compare_price > $variant->price;
                @endphp

                <div class="absolute top-4 left-4 flex flex-col gap-2 z-10">
                    @if($isOnSale)
                        <span class="b-sale">Sale</span>
                    @elseif($isNew)
                        <span class="b-new">New</span>
                    @endif
                </div>

                {{-- Image nav arrows (only if multiple images) --}}
                @if($images->count() > 1)
                    <button
                        @click="activeImage = activeImage > 0 ? activeImage - 1 : {{ $images->count() - 1 }}"
                        class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 glass flex items-center justify-center rounded-full z-10 transition-opacity hover:opacity-100 opacity-60"
                        style="cursor:none">
                        <svg class="w-4 h-4 text-pearl" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/>
                        </svg>
                    </button>
                    <button
                        @click="activeImage = activeImage < {{ $images->count() - 1 }} ? activeImage + 1 : 0"
                        class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 glass flex items-center justify-center rounded-full z-10 transition-opacity hover:opacity-100 opacity-60"
                        style="cursor:none">
                        <svg class="w-4 h-4 text-pearl" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
                        </svg>
                    </button>
                @endif
            </div>

            {{-- Thumbnail Strip --}}
            @if($images->count() > 1)
                <div class="flex gap-3 overflow-x-auto pb-1" style="scrollbar-width:none">
                    @foreach($images as $idx => $img)
                        <button
                            @click="activeImage = {{ $idx }}"
                            class="flex-shrink-0 w-20 h-24 rounded-sm overflow-hidden transition-all duration-300"
                            :class="activeImage === {{ $idx }}
                                ? 'ring-1 ring-warm opacity-100'
                                : 'opacity-40 hover:opacity-70'"
                            style="cursor:none">
                            <img
                                src="{{ asset('storage/'.$img->image_url) }}"
                                alt="{{ $img->alt_text ?? $product->name }}"
                                class="w-full h-full object-cover"
                                onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ════ RIGHT: PRODUCT INFO ════ --}}
        <div class="flex flex-col gap-6 lg:py-2">

            {{-- Category + Status --}}
            <div class="flex items-center gap-3">
                @if($product->category)
                    <a href="{{ route('categories.show', $product->category->slug) }}"
                       class="font-heading text-[10px] tracking-[.2em] uppercase text-warm hover-u"
                       style="cursor:none">
                        {{ $product->category->name }}
                    </a>
                    <span style="color:rgba(245,243,239,.15)">·</span>
                @endif
                <span class="font-heading text-[10px] tracking-widest uppercase {{ $product->status === 'active' ? 'text-sage' : 'text-ember' }}">
                    {{ $product->status === 'active' ? '● In Stock' : '○ Out of Stock' }}
                </span>
            </div>

            {{-- Product Name --}}
            <h1 class="font-display text-[clamp(2rem,4vw,3.2rem)] font-light text-pearl leading-tight">
                {{ $product->name }}
            </h1>

            {{-- Static rating (wire to reviews table when ready) --}}
            <div class="flex items-center gap-3">
                <span class="stars">★★★★★</span>
                <span class="font-heading text-[11px] tracking-wider" style="color:rgba(245,243,239,.35)">
                    4.8 · 24 reviews
                </span>
                <a href="#reviews" class="font-heading text-[10px] tracking-widest uppercase text-warm/60 hover:text-warm transition-colors" style="cursor:none">
                    Read Reviews
                </a>
            </div>

            {{-- Price --}}
            @php
                $activeVariants = $product->productVariants->where('status', 'active');
                $selectedVar    = $activeVariants->first() ?? $product->productVariants->first();
                $displayPrice   = $selectedVar ? number_format($selectedVar->price, 0) : null;
                $comparePrice   = ($selectedVar && $selectedVar->compare_price)
                                    ? number_format($selectedVar->compare_price, 0) : null;
                $discPct        = ($selectedVar && $selectedVar->compare_price && $selectedVar->compare_price > $selectedVar->price)
                                    ? round((1 - $selectedVar->price / $selectedVar->compare_price) * 100) : null;
            @endphp

            <div class="flex items-end gap-4" style="border-top:1px solid rgba(245,243,239,.06);border-bottom:1px solid rgba(245,243,239,.06);padding:20px 0">
                @if($displayPrice)
                    <span class="font-display text-4xl font-light text-pearl">Rs. {{ $displayPrice }}</span>
                @else
                    <span class="font-display text-3xl font-light" style="color:rgba(245,243,239,.3)">Price unavailable</span>
                @endif

                @if($comparePrice)
                    <span class="font-heading text-lg line-through mb-1" style="color:rgba(245,243,239,.25)">
                        Rs. {{ $comparePrice }}
                    </span>
                @endif

                @if($discPct)
                    <span class="b-sale mb-1">Save {{ $discPct }}%</span>
                @endif
            </div>

            {{-- Short Description --}}
            @if($product->description)
                <p class="text-[14px] leading-relaxed" style="color:rgba(245,243,239,.5)">
                    {{ Str::limit($product->description, 180) }}
                </p>
            @endif

            {{-- Variants Selector --}}
            @if($product->productVariants->count() > 1)
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <p class="font-heading text-[11px] tracking-[.15em] uppercase text-pearl/60">
                            Select Variant
                        </p>
                        <span class="font-heading text-[10px] tracking-widest uppercase text-warm/50">
                            {{ $activeVariants->count() }} available
                        </span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($product->productVariants as $vi => $v)
                            <button
                                @click="selectedVariant = {{ $vi }}"
                                :class="selectedVariant === {{ $vi }}
                                    ? 'border-warm text-warm bg-warm/8'
                                    : 'border-pearl/15 text-pearl/40 hover:border-pearl/40 hover:text-pearl/70'"
                                class="font-heading font-semibold text-[11px] tracking-wider px-4 py-2.5 border transition-all rounded-sm {{ $v->status !== 'active' ? 'opacity-30 pointer-events-none line-through' : '' }}"
                                style="cursor:none">
                                {{ $v->sku }}
                                @if($v->price)
                                    <span class="ml-1.5 text-[10px] opacity-60">Rs. {{ number_format($v->price, 0) }}</span>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Quantity + Add to Cart --}}
            <div class="flex flex-col sm:flex-row gap-3">
                {{-- Qty Stepper --}}
                <div class="flex items-center glass h-14 w-36 flex-shrink-0">
                    <button @click="decreaseQty()" class="flex-1 h-full flex items-center justify-center text-pearl/50 hover:text-warm transition-colors" style="cursor:none">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/>
                        </svg>
                    </button>
                    <span class="font-heading font-bold text-sm text-pearl w-8 text-center" x-text="qty"></span>
                    <button @click="increaseQty()" class="flex-1 h-full flex items-center justify-center text-pearl/50 hover:text-warm transition-colors" style="cursor:none">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                    </button>
                </div>

                {{-- Add to Cart --}}
                <button @click="addToCart()" class="btn-p flex-1 justify-center h-14" style="cursor:none;padding-top:0;padding-bottom:0">
                    Add to Bag
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                    </svg>
                </button>

                {{-- Wishlist --}}
                <button @click="addToWishlist()" class="w-14 h-14 glass flex items-center justify-center flex-shrink-0 hover:border-warm/40 transition-colors" style="cursor:none">
                    <svg class="w-5 h-5 text-pearl/50 hover:text-warm transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>
                    </svg>
                </button>
            </div>

            {{-- Trust Badges --}}
            <div class="grid grid-cols-3 gap-3">
                @foreach([
                    ['icon'=>'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12','label'=>'Free Shipping'],
                    ['icon'=>'M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3','label'=>'Easy Returns'],
                    ['icon'=>'M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z','label'=>'Secure Pay'],
                ] as $badge)
                <div class="glass-warm p-3 flex flex-col items-center text-center gap-1.5">
                    <svg class="w-4 h-4 text-warm" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $badge['icon'] }}"/>
                    </svg>
                    <span class="font-heading text-[9px] tracking-widest uppercase text-pearl/50">{{ $badge['label'] }}</span>
                </div>
                @endforeach
            </div>

            {{-- Share --}}
            <div class="flex items-center gap-4" style="border-top:1px solid rgba(245,243,239,.06);padding-top:16px">
                <span class="font-heading text-[10px] tracking-[.2em] uppercase" style="color:rgba(245,243,239,.3)">Share</span>
                @foreach([
                    ['label'=>'Facebook','url'=>'https://facebook.com/sharer/sharer.php?u='.urlencode(request()->url())],
                    ['label'=>'WhatsApp','url'=>'https://api.whatsapp.com/send?text='.urlencode($product->name.' '.request()->url())],
                    ['label'=>'Copy Link','url'=>'#'],
                ] as $share)
                <a href="{{ $share['url'] }}" target="_blank"
                   class="font-heading text-[10px] tracking-widest uppercase hover-u transition-colors"
                   style="color:rgba(245,243,239,.35);cursor:none">
                    {{ $share['label'] }}
                </a>
                @endforeach
            </div>

        </div>{{-- /right col --}}
    </div>{{-- /grid --}}
</section>

{{-- ═══ PRODUCT DETAIL TABS ═══ --}}
<section class="max-w-[1400px] mx-auto px-6 xl:px-10 py-12" id="details">

    {{-- Tab Nav --}}
    <div class="flex gap-0" style="border-bottom:1px solid rgba(245,243,239,.08)">
        @foreach(['description'=>'Description','details'=>'Details','shipping'=>'Shipping & Returns'] as $k=>$label)
        <button
            @click="tab = '{{ $k }}'"
            :class="tab === '{{ $k }}'
                ? 'text-warm border-b-warm'
                : 'text-pearl/30 hover:text-pearl/60'"
            class="font-heading font-semibold text-[11px] tracking-[.15em] uppercase px-6 py-4 border-b-2 border-transparent transition-all"
            style="cursor:none;margin-bottom:-1px">
            {{ $label }}
        </button>
        @endforeach
    </div>

    {{-- Tab Panels --}}
    <div class="py-10 max-w-2xl">

        {{-- Description --}}
        <div x-show="tab === 'description'" x-transition>
            @if($product->description)
                <p class="text-[15px] leading-relaxed" style="color:rgba(245,243,239,.55)">
                    {{ $product->description }}
                </p>
            @else
                <p class="text-[14px]" style="color:rgba(245,243,239,.3)">No description available.</p>
            @endif
        </div>

        {{-- Details --}}
        <div x-show="tab === 'details'" x-transition>
            <div class="space-y-4">
                @php
                $details = [
                    'Product Name'  => $product->name,
                    'Category'      => $product->category?->name ?? 'N/A',
                    'Status'        => ucfirst($product->status),
                    'SKU'           => $product->productVariants->first()?->sku ?? 'N/A',
                    'Variants'      => $product->productVariants->count() . ' available',
                    'Added'         => $product->created_at->format('d M Y'),
                ];
                @endphp
                @foreach($details as $key => $val)
                <div class="flex items-start gap-6" style="border-bottom:1px solid rgba(245,243,239,.05);padding-bottom:14px">
                    <span class="font-heading text-[11px] tracking-widest uppercase w-32 flex-shrink-0" style="color:rgba(245,243,239,.3)">
                        {{ $key }}
                    </span>
                    <span class="font-heading text-[12px] font-medium text-pearl/70">{{ $val }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Shipping --}}
        <div x-show="tab === 'shipping'" x-transition>
            <div class="space-y-6">
                @foreach([
                    ['icon'=>'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12','title'=>'Free Standard Shipping','body'=>'Orders over Rs. 5,000 ship free within Pakistan. Delivery in 3–5 business days.'],
                    ['icon'=>'M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3','title'=>'30-Day Returns','body'=>'Not satisfied? Return your item within 30 days of delivery for a full refund or exchange. Items must be unused and in original packaging.'],
                    ['icon'=>'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z','title'=>'Payment Options','body'=>'We accept VISA, Mastercard, JazzCash, EasyPaisa, and Cash on Delivery (COD) across Pakistan.'],
                ] as $item)
                <div class="flex gap-4">
                    <div class="w-10 h-10 glass-warm flex items-center justify-center flex-shrink-0 rounded-sm">
                        <svg class="w-4 h-4 text-warm" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-heading font-semibold text-[12px] tracking-wider text-pearl mb-1">{{ $item['title'] }}</p>
                        <p class="text-[13px] leading-relaxed" style="color:rgba(245,243,239,.4)">{{ $item['body'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ═══ RELATED PRODUCTS ═══ --}}
@if(isset($relatedProducts) && $relatedProducts->isNotEmpty())
<section class="py-20 max-w-[1400px] mx-auto px-6 xl:px-10">

    <div class="line mb-16"></div>

    <div class="flex items-end justify-between mb-12">
        <div>
            <p class="eyebrow">You May Also Like</p>
            <h2 class="font-display text-[clamp(1.8rem,3vw,2.8rem)] font-light">
                Related <em class="italic text-warm">Pieces</em>
            </h2>
        </div>
        <a href="{{ route('categories.show', $product->category?->slug ?? '#') }}" class="btn-g hidden lg:flex" style="cursor:none">
            View More
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
            </svg>
        </a>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($relatedProducts as $rp)
            @php
                $rpImg     = $rp->images->where('is_primary',1)->first() ?? $rp->images->first();
                $rpImgUrl  = $rpImg ? asset('storage/'.$rpImg->image_url) : asset('images/placeholder.jpg');
                $rpVariant = $rp->productVariants->where('status','active')->first();
                $rpPrice   = $rpVariant ? number_format($rpVariant->price, 0) : null;
                $rpIsNew   = $rp->created_at->diffInDays(now()) <= 30;
            @endphp
            <div class="p-card" x-data="{w:false}">
                <a href="{{ route('product.show', $rp->slug) }}" style="cursor:none">
                    <div class="pi relative rounded-sm overflow-hidden" style="aspect-ratio:3/4">
                        <img src="{{ $rpImgUrl }}" alt="{{ $rp->name }}" class="w-full h-full object-cover" loading="lazy">
                        <div class="p-overlay"></div>
                        @if($rpIsNew)
                            <span class="absolute top-3 left-3 z-10 b-new">New</span>
                        @endif
                        <button @click.prevent="w=!w" class="absolute top-3 right-3 z-10 w-8 h-8 rounded-full flex items-center justify-center" style="background:rgba(11,11,15,.5);backdrop-filter:blur(8px);border:1px solid rgba(245,243,239,.12);cursor:none">
                            <svg class="w-3.5 h-3.5" :class="w?'text-ember':'text-pearl/50'" :style="w?'fill:#E8643A':''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>
                            </svg>
                        </button>
                        <div class="p-actions px-4">
                            <button @click.prevent="$dispatch('add-to-cart')" class="btn-p w-full justify-center !py-3 !text-[10px]" style="cursor:none">
                                Quick Add
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            </button>
                        </div>
                    </div>
                </a>
                <div class="mt-4 space-y-1">
                    <a href="{{ route('product.show', $rp->slug) }}" style="cursor:none">
                        <h3 class="hover-u font-heading font-semibold text-[13px] text-pearl leading-tight">{{ $rp->name }}</h3>
                    </a>
                    <div class="flex items-center gap-1.5">
                        <span class="stars text-[10px]">★★★★★</span>
                    </div>
                    @if($rpPrice)
                        <p class="font-heading font-semibold text-sm text-pearl">Rs. {{ $rpPrice }}</p>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

</div>{{-- /alpine wrapper --}}

@endsection