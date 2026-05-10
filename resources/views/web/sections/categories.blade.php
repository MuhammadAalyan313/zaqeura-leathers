{{-- ═══ CATEGORIES — DYNAMIC BENTO GRID ═══ --}}
<section class="py-28 max-w-[1400px] mx-auto px-6 xl:px-10">

    <div class="flex items-end justify-between mb-14">
        <div>
            <p class="eyebrow">Explore</p>
            <h2 class="font-display text-[clamp(2rem,4vw,3.5rem)] font-light leading-tight">
                Shop by <em class="italic text-warm">Category</em>
            </h2>
        </div>
        <a href="{{ route('categories.index') }}" class="btn-g hidden lg:flex">
            All Categories
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
            </svg>
        </a>
    </div>

    @if($categories->isEmpty())
        {{-- Empty State --}}
        <div class="flex flex-col items-center justify-center py-24 text-center">
            <svg class="w-16 h-16 mb-6" style="color:rgba(245,243,239,.08)" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/>
            </svg>
            <p class="font-display text-2xl font-light" style="color:rgba(245,243,239,.25)">No categories yet</p>
            <p class="font-heading text-[11px] tracking-widest uppercase mt-2" style="color:rgba(245,243,239,.15)">Check back soon</p>
        </div>

    @else
        @php
            $heroCategory    = $categories->first();
            $otherCategories = $categories->skip(1)->take(4);  
            $remaining       = $categories->skip(5);          

            $colSpans = [
                0 => 'col-span-6 lg:col-span-4',
                1 => 'col-span-6 lg:col-span-3',
                2 => 'col-span-6 lg:col-span-3',
                3 => 'col-span-6 lg:col-span-4',
            ];

            $fontSizes = [
                0 => 'text-2xl',
                1 => 'text-xl',
                2 => 'text-xl',
                3 => 'text-2xl',
            ];

            $fallbacks = [
                'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=900&q=80',
                'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&q=80',
                'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=500&q=80',
                'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=500&q=80',
                'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&q=80',
            ];
        @endphp

        {{-- ── BENTO GRID ROW 1 + 2 ── --}}
        <div class="grid grid-cols-12 gap-4" style="grid-template-rows:380px 280px">

            {{-- ── HERO CATEGORY (large left, spans both rows) ── --}}
            <a href="{{ route('categories.show', $heroCategory->slug) }}"
               class="c-card col-span-12 lg:col-span-5 rounded-sm overflow-hidden"
               style="cursor:none">

                <img
                    src="{{ $heroCategory->image ? asset('storage/'.$heroCategory->image) : $fallbacks[0] }}"
                    class="w-full h-full object-cover"
                    alt="{{ $heroCategory->name }}"
                    onerror="this.src='{{ $fallbacks[0] }}'">

                <div class="c-content">
                    {{-- Product count badge --}}
                    @php $heroCount = $heroCategory->products()->where('status','active')->count(); @endphp
                    @if($heroCount > 0)
                        <span class="b-new inline-block mb-2">{{ $heroCount }} {{ Str::plural('Item', $heroCount) }}</span>
                    @endif

                    <h3 class="font-display text-3xl text-pearl font-light">{{ $heroCategory->name }}</h3>

                    <span class="btn-g mt-3 inline-flex text-warm/80">
                        Shop Now
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </span>
                </div>
            </a>

            {{-- ── OTHER CATEGORIES (slots 2–5) ── --}}
            @foreach($otherCategories as $i => $category)
                @php
                    $span     = $colSpans[$i]  ?? 'col-span-6 lg:col-span-3';
                    $fontSize = $fontSizes[$i] ?? 'text-xl';
                    $img      = $category->image
                                    ? asset('storage/'.$category->image)
                                    : ($fallbacks[$i + 1] ?? $fallbacks[1]);
                    $count    = $category->products()->where('status','active')->count();
                @endphp

                <a href="{{ route('categories.show', $category->slug) }}"
                   class="c-card {{ $span }} rounded-sm overflow-hidden"
                   style="cursor:none">

                    <img
                        src="{{ $img }}"
                        class="w-full h-full object-cover"
                        alt="{{ $category->name }}"
                        onerror="this.src='{{ $fallbacks[1] }}'">

                    <div class="c-content">
                        <h3 class="font-display {{ $fontSize }} text-pearl font-light">{{ $category->name }}</h3>
                        @if($count > 0)
                            <p class="font-heading text-[10px] tracking-wider mt-1" style="color:rgba(245,243,239,.4)">
                                {{ $count }} {{ Str::plural('Item', $count) }}
                            </p>
                        @endif
                    </div>
                </a>
            @endforeach

            {{-- ── PROMO TILE (always last in row 2) ── --}}
            <div class="col-span-12 lg:col-span-5 rounded-sm glass-warm flex flex-col justify-between p-8">
                <div>
                    <span class="b-sale inline-block mb-4">Limited Offer</span>
                    <h3 class="font-display text-4xl font-light text-pearl leading-tight">
                        Up to <em class="text-ember">40%</em><br>Off Sale
                    </h3>
                    <p class="text-sm mt-3 leading-relaxed max-w-xs" style="color:rgba(245,243,239,.4)">
                        Premium pieces at unbeatable prices. For a very limited time only.
                    </p>
                </div>
                <a href="{{ route('products.sale') }}" class="btn-p mt-6 self-start" style="cursor:none">
                    Shop Sale
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </a>
            </div>

        </div>{{-- /bento grid --}}

        {{-- ── OVERFLOW CATEGORIES (if DB has more than 5) ── --}}
        @if($remaining->isNotEmpty())
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
                @foreach($remaining as $category)
                    @php
                        $count = $category->products()->where('status','active')->count();
                        $img   = $category->image
                                    ? asset('storage/'.$category->image)
                                    : $fallbacks[array_rand($fallbacks)];
                    @endphp
                    <a href="{{ route('categories.show', $category->slug) }}"
                       class="c-card rounded-sm overflow-hidden"
                       style="height:200px;cursor:none">
                        <img src="{{ $img }}" class="w-full h-full object-cover" alt="{{ $category->name }}" onerror="this.src='{{ $fallbacks[0] }}'">
                        <div class="c-content">
                            <h3 class="font-display text-xl text-pearl font-light">{{ $category->name }}</h3>
                            @if($count > 0)
                                <p class="font-heading text-[10px] tracking-wider mt-1" style="color:rgba(245,243,239,.4)">
                                    {{ $count }} {{ Str::plural('Item', $count) }}
                                </p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

    @endif

</section>