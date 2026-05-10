{{-- ═══ FEATURED PRODUCTS ═══ --}}
<section class="py-28 max-w-[1400px] mx-auto px-6 xl:px-10" x-data="{tab:'all'}">

    {{-- Section Header + Filter Tabs --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 mb-14">
        <div>
            <p class="eyebrow">Curated For You</p>
            <h2 class="font-display text-[clamp(2rem,4vw,3.5rem)] font-light">
                Featured <em class="italic text-warm">Pieces</em>
            </h2>
        </div>

        {{-- Category Filter Tabs --}}
        <div class="flex flex-wrap gap-1 glass p-1">
            <button
                @click="tab='all'"
                :class="tab==='all' ? 'bg-warm text-ink' : 'text-pearl/40 hover:text-pearl'"
                class="font-heading font-semibold text-[10px] tracking-[.15em] uppercase px-5 py-2.5 transition-all"
                style="cursor:none">
                All
            </button>

            @foreach($categories as $category)
                <button
                    @click="tab='{{ $category->slug }}'"
                    :class="tab==='{{ $category->slug }}' ? 'bg-warm text-ink' : 'text-pearl/40 hover:text-pearl'"
                    class="font-heading font-semibold text-[10px] tracking-[.15em] uppercase px-5 py-2.5 transition-all"
                    style="cursor:none">
                    {{ $category->name }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- Products Grid --}}
    @if($products->isEmpty())
        <div class="flex flex-col items-center justify-center py-24 text-center">
            <svg class="w-16 h-16 text-pearl/10 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
            </svg>
            <p class="font-display text-2xl text-pearl/30 font-light">No products available</p>
            <p class="font-heading text-[11px] tracking-widest uppercase text-pearl/20 mt-2">Check back soon</p>
        </div>

    @else
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">

            @foreach($products as $product)

                @php
                    $primaryImage = $product->images->where('is_primary', 1)->first()
                                 ?? $product->images->first();

                    $imageUrl = $primaryImage
                        ? asset('storage/' . $primaryImage->image_url)
                        : asset('images/placeholder.jpg');

                    $altText = $primaryImage?->alt_text ?? $product->name;

                    $variant = $product->productVariants
                        ->where('status', 'active')
                        ->first() ?? $product->productVariants->first();

                    $price      = $variant ? number_format($variant->price, 0) : 'N/A';
                    $origPrice  = ($variant && $variant->compare_price)
                                    ? number_format($variant->compare_price, 0)
                                    : null;

                    $discountPct = null;
                    if ($variant && $variant->compare_price && $variant->compare_price > $variant->price) {
                        $discountPct = round((1 - $variant->price / $variant->compare_price) * 100);
                    }

                    $isNew      = $product->created_at->diffInDays(now()) <= 30;
                    $isOnSale   = $discountPct !== null;
                    $badgeType  = $isOnSale ? 'sale' : ($isNew ? 'new' : 'hot');
                    $badgeLabel = $isOnSale ? 'Sale' : ($isNew ? 'New' : 'Trending');
                    $badgeClass = $isOnSale ? 'b-sale' : ($isNew ? 'b-new' : 'b-hot');

                    $catSlug = $product->category?->slug ?? 'uncategorized';
                @endphp

                <div
                    class="p-card"
                    x-data="{ w: false }"
                    x-show="tab === 'all' || tab === '{{ $catSlug }}'"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-end="opacity-0 scale-95">

                    {{-- Image Container --}}
                    <div class="pi relative rounded-sm overflow-hidden" style="aspect-ratio:3/4">

                        <img
                            src="{{ $imageUrl }}"
                            alt="{{ $altText }}"
                            class="w-full h-full object-cover"
                            loading="lazy"
                            onerror="this.src='{{ asset('images/placeholder.jpg') }}'">

                        {{-- Dark overlay on hover --}}
                        <div class="p-overlay"></div>

                        {{-- Badge --}}
                        <span class="absolute top-3 left-3 z-10 {{ $badgeClass }}">
                            {{ $badgeLabel }}
                        </span>

                        {{-- Wishlist Button --}}
                        <button
                            @click="w = !w"
                            class="absolute top-3 right-3 z-10 w-8 h-8 rounded-full flex items-center justify-center"
                            style="background:rgba(11,11,15,.5);backdrop-filter:blur(8px);border:1px solid rgba(245,243,239,.12);cursor:none;transition:all .3s ease"
                            :title="w ? 'Remove from wishlist' : 'Add to wishlist'">
                            <svg
                                class="w-3.5 h-3.5 transition-all"
                                :class="w ? 'text-ember' : 'text-pearl/50'"
                                :style="w ? 'fill:#E8643A' : ''"
                                fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>
                            </svg>
                        </button>

                        {{-- Quick Add to Cart --}}
                        <div class="p-actions px-4">
                            <button
                                @click="$store.cart.add({{ $variant->id }}, 1)"
                                class="btn-p w-full justify-center !py-3 !text-[10px]"
                                style="cursor:none">
                                Quick Add
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                </svg>
                            </button>
                        </div>

                        {{-- Multiple images indicator --}}
                        @if($product->images->count() > 1)
                            <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-1 z-10">
                                @foreach($product->images->take(4) as $idx => $img)
                                    <span class="w-1 h-1 rounded-full {{ $idx === 0 ? 'bg-warm' : 'bg-pearl/30' }}"></span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Product Info --}}
                    <div class="mt-4 space-y-1">

                        {{-- Product Name --}}
                        <a href="{{ route('product.show', $product->slug) }}" style="cursor:none">
                            <h3 class="hover-u font-heading font-semibold text-[13px] text-pearl leading-tight">
                                {{ $product->name }}
                            </h3>
                        </a>

                        {{-- Category Name --}}
                        @if($product->category)
                            <p class="font-heading text-[11px] tracking-wider" style="color:rgba(245,243,239,.3)">
                                {{ $product->category->name }}
                            </p>
                        @endif

                        {{-- Star Rating --}}
                        <div class="flex items-center gap-1.5">
                            <span class="stars text-[10px]">★★★★★</span>
                            <span class="text-[11px]" style="color:rgba(245,243,239,.3)">({{ rand(10,50) }})</span>
                        </div>

                        {{-- Price --}}
                        <div class="flex items-center gap-2 pt-1">
                            @if($price !== 'N/A')
                                <span class="font-heading font-semibold text-sm text-pearl">
                                    Rs. {{ $price }}
                                </span>
                            @else
                                <span class="font-heading text-sm text-pearl/40">Price N/A</span>
                            @endif

                            @if($origPrice)
                                <span class="text-xs line-through" style="color:rgba(245,243,239,.3)">
                                    Rs. {{ $origPrice }}
                                </span>
                            @endif

                            @if($discountPct)
                                <span class="text-ember font-heading font-bold text-[10px]">
                                    -{{ $discountPct }}%
                                </span>
                            @endif
                        </div>

                        {{-- Variant count --}}
                        @if($product->productVariants->count() > 1)
                            <p class="font-heading text-[10px] tracking-wider" style="color:rgba(245,243,239,.2)">
                                {{ $product->productVariants->where('status','active')->count() }} variants available
                            </p>
                        @endif
                    </div>
                </div>

            @endforeach
        </div>
    @endif

    {{-- View All CTA --}}
    <div class="flex justify-center mt-14">
        <a href="{{ route('products.index') }}" class="btn-s px-12">
            View All Products
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
            </svg>
        </a>
    </div>

</section>