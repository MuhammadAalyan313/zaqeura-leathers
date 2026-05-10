{{-- resources/views/partials/web/header.blade.php --}}

<div x-data="{
    menu: false,
    search: false,
    cartOpen: false
}" class="relative">

    <!-- Scroll bar -->
    <div id="scroll-bar"></div>

    <!-- Custom Cursor -->
    <div id="cursor"></div>
    <div id="cursor-trail"></div>

    <!-- Toast -->
    <div x-show="$store.cart.toast"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-end="opacity-0"
         class="fixed bottom-8 left-1/2 -translate-x-1/2 z-[9000] glass-warm px-6 py-3 font-heading font-semibold text-[11px] tracking-widest uppercase text-warm pointer-events-none whitespace-nowrap"
         x-text="$store.cart.toastMsg"></div>

    <!-- Cart backdrop -->
    <div class="cart-back" :class="cartOpen && 'open'" @click="cartOpen = false"></div>

    <!-- Cart sidebar -->
    <div class="cart-side" :class="cartOpen && 'open'">
        <div class="p-8 flex flex-col h-full">
            <!-- Header -->
            <div class="flex items-center justify-between mb-8">
                <h2 class="font-heading font-bold text-sm tracking-widest uppercase text-pearl">
                    Your Bag
                    <span class="text-warm" x-text="' (' + $store.cart.count + ')'"></span>
                </h2>
                <button @click="cartOpen = false" class="text-pearl/40 hover:text-pearl transition-colors" style="cursor:none">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Items list -->
            <div class="flex-1 overflow-y-auto space-y-4 mb-6">
                <template x-if="$store.cart.items.length === 0">
                    <div class="flex flex-col items-center justify-center py-10 text-center">
                        <svg class="w-12 h-12 mb-3" style="color:rgba(245,243,239,.1)" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                        </svg>
                        <p class="font-heading text-[11px] tracking-widest uppercase" style="color:rgba(245,243,239,.2)">Your bag is empty</p>
                    </div>
                </template>

                <template x-for="item in $store.cart.items" :key="item.id">
                    <div class="flex gap-4 pb-4" style="border-bottom:1px solid rgba(245,243,239,.06)">
                        <!-- Image -->
                        <div class="w-16 h-20 flex-shrink-0 rounded-sm overflow-hidden" style="background:rgba(245,243,239,.03)">
                            <img :src="item.product_image ? '/storage/' + item.product_image : '/images/placeholder.jpg'"
                                 :alt="item.product_name"
                                 class="w-full h-full object-cover">
                        </div>
                        <!-- Info -->
                        <div class="flex-1 min-w-0">
                            <p class="font-heading font-semibold text-[12px] text-pearl truncate" x-text="item.product_name"></p>
                            <p class="font-heading text-[10px] tracking-wider mt-0.5" style="color:rgba(245,243,239,.3)" x-text="'SKU: ' + item.sku"></p>
                            <p class="text-warm text-[12px] mt-1" x-text="'Rs. ' + item.price.toLocaleString()"></p>
                            <!-- Qty control -->
                            <div class="flex items-center mt-2 gap-1">
                                <button @click="$store.cart.update(item.id, item.quantity - 1)" class="w-5 h-5 flex items-center justify-center text-pearl/40 hover:text-warm transition-colors" style="cursor:none">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/></svg>
                                </button>
                                <span class="font-heading font-bold text-[11px] text-pearl w-4 text-center" x-text="item.quantity"></span>
                                <button @click="$store.cart.update(item.id, item.quantity + 1)" class="w-5 h-5 flex items-center justify-center text-pearl/40 hover:text-warm transition-colors" style="cursor:none">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                </button>
                                <button @click="$store.cart.remove(item.id)" class="ml-auto text-ember/40 hover:text-ember transition-colors" style="cursor:none">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Divider -->
            <div class="h-px mb-4" style="background:rgba(245,243,239,.06)"></div>

            <!-- Totals -->
            <div class="space-y-2 mb-6">
                <div class="flex justify-between">
                    <span class="font-heading text-[12px]" style="color:rgba(245,243,239,.4)">Subtotal</span>
                    <span class="font-heading text-[12px] text-pearl" x-text="'Rs. ' + $store.cart.subtotal.toLocaleString()"></span>
                </div>
                <div class="flex justify-between">
                    <span class="font-heading text-[12px]" style="color:rgba(245,243,239,.4)">Shipping</span>
                    <span class="font-heading text-[12px] text-sage" x-text="$store.cart.shipping === 0 ? 'Free' : 'Rs. ' + $store.cart.shipping"></span>
                </div>
            </div>

            <!-- Divider -->
            <div class="h-px mb-4" style="background:rgba(245,243,239,.08)"></div>

            <!-- Grand Total -->
            <div class="flex justify-between items-end mb-6">
                <span class="font-heading font-bold text-[12px] tracking-widest uppercase text-pearl">Total</span>
                <span class="font-display text-2xl font-light text-pearl" x-text="'Rs. ' + $store.cart.grand_total.toLocaleString()"></span>
            </div>

            <!-- CTAs -->
            <template x-if="$store.cart.count > 0">
                <div class="space-y-2">
                    <a href="/cart" class="btn-p w-full justify-center text-center" style="cursor:none;padding:14px">
                        View Cart
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                    @auth
                    <a href="/checkout" class="btn-s w-full justify-center text-center" style="cursor:none;padding:14px">
                        Checkout
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                    @else
                    <p class="font-heading text-[10px] tracking-wider text-center" style="color:rgba(245,243,239,.3)">
                        <a href="{{ route('login') }}?redirect=/checkout" class="text-warm hover:text-warm/80" style="cursor:none">Login</a> to checkout
                    </p>
                    @endauth
                </div>
            </template>
        </div>
    </div>

    <!-- Announcement bar -->
    <div style="background:linear-gradient(90deg,#1A1410,#0F0B08,#1A1410);border-bottom:1px solid rgba(200,184,154,.1)" class="py-2.5 overflow-hidden">
        <div style="overflow:hidden;white-space:nowrap">
            <div class="marquee-track">
                @for($i=0;$i<2;$i++)
                <span class="inline-flex items-center gap-8 px-6">
                    <span class="font-heading text-[10px] tracking-[.2em] uppercase text-warm/70">Free Shipping Above Rs. 5,000</span>
                    <span class="text-warm/25">✦</span>
                    <span class="font-heading text-[10px] tracking-[.2em] uppercase text-warm/70">Summer Collection 2025 — Now Live</span>
                    <span class="text-warm/25">✦</span>
                    <span class="font-heading text-[10px] tracking-[.2em] uppercase text-warm/70">AURA15 → 15% Off Your First Order</span>
                    <span class="text-warm/25">✦</span>
                    <span class="font-heading text-[10px] tracking-[.2em] uppercase text-warm/70">Easy 30-Day Returns</span>
                    <span class="text-warm/25">✦</span>
                </span>
                @endfor
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="sticky top-0 z-50" style="background:rgba(11,11,15,.88);backdrop-filter:blur(24px) saturate(1.8);border-bottom:1px solid rgba(245,243,239,.06)">
        <div class="max-w-[1400px] mx-auto px-6 xl:px-10">
            <div class="flex items-center h-[68px] gap-6">

                <!-- Mobile menu toggle -->
                <button @click="menu=!menu" class="lg:hidden text-pearl/60 hover:text-warm transition-colors" style="cursor:none">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/>
                    </svg>
                </button>

                <!-- Desktop nav links -->
                <div class="hidden lg:flex items-center gap-7 flex-1">
                    @foreach(['New In','Women','Men','Accessories','Sale'] as $l)
                    <a href="#" class="nav-link {{ $l==='Sale'?'!text-ember':'' }}">{{ $l }}</a>
                    @endforeach
                </div>

                <!-- Logo -->
                <a href="/" class="font-display text-[28px] font-medium tracking-[.3em] uppercase text-gradient absolute left-1/2 -translate-x-1/2">AURA</a>

                <!-- Right icons -->
                <div class="flex items-center gap-5 flex-1 justify-end">
                    <!-- Search -->
                    <button @click="search=!search" class="text-pearl/50 hover:text-warm transition-colors" style="cursor:none">
                        <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                        </svg>
                    </button>
                    <!-- Account -->
                    <a href="#" class="hidden lg:block text-pearl/50 hover:text-warm transition-colors" style="cursor:none">
                        <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/>
                        </svg>
                    </a>
                    <!-- Wishlist -->
                    <a href="#" class="hidden lg:block text-pearl/50 hover:text-warm transition-colors" style="cursor:none">
                        <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>
                        </svg>
                    </a>
                    <!-- Cart -->
                    <button @click="cartOpen = true" class="relative text-pearl/50 hover:text-warm transition-colors" style="cursor:none">
                        <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                        </svg>
                        <span class="absolute -top-1.5 -right-1.5 w-4 h-4 rounded-full bg-ember text-white font-heading font-bold text-[9px] flex items-center justify-center" x-text="$store.cart.count" x-show="$store.cart.count > 0"></span>
                    </button>
                </div>
            </div>

            <!-- Search dropdown -->
            <div x-show="search" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-3" x-transition:enter-end="opacity-100 translate-y-0" class="pb-5 pt-1">
                <div class="relative">
                    <input type="text" placeholder="Search products, brands, styles..." class="newsletter-input pr-12 text-sm">
                    <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-pearl/30" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                    </svg>
                </div>
            </div>

            <!-- Mobile menu -->
            <div x-show="menu" x-transition style="border-top:1px solid rgba(245,243,239,.08)" class="lg:hidden">
                <div class="px-6 py-6 space-y-4">
                    @foreach(['New In','Women','Men','Accessories','Sale','My Account','Wishlist'] as $l)
                    <a href="#" class="block nav-link py-1 !text-pearl/60" style="cursor:none">{{ $l }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </nav>

</div>