<section class="relative min-h-[100svh] flex items-center overflow-hidden">
  <!-- Orbs -->
  <div class="orb w-[700px] h-[700px] bg-warm/5" style="top:-200px;right:-150px;animation:float 10s ease-in-out infinite"></div>
  <div class="orb w-[400px] h-[400px] bg-ember/4" style="bottom:-100px;left:-80px;animation:float 7s ease-in-out infinite reverse"></div>

  <!-- BG Image -->
  <div class="absolute inset-0 z-0">
    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1800&q=85" alt="Hero" class="w-full h-full object-cover opacity-25">
    <div class="absolute inset-0" style="background:linear-gradient(105deg,rgba(11,11,15,1) 0%,rgba(11,11,15,.88) 50%,rgba(11,11,15,.5) 100%)"></div>
  </div>

  <div class="relative z-10 max-w-[1400px] mx-auto px-6 xl:px-10 w-full grid lg:grid-cols-2 gap-16 items-center py-24">
    <div>
      <div class="a-up flex items-center gap-3 mb-8">
        <span class="live-dot"></span>
        <span class="font-heading text-[10px] tracking-[.2em] uppercase text-sage/80">Summer Collection 2025 — Now Available</span>
      </div>

      <h1 class="font-display leading-[.92] mb-8">
        <span class="a-up block text-[clamp(3.5rem,8vw,7rem)] font-light text-pearl">Dress With</span>
        <span class="a-up2 block text-[clamp(3.5rem,8vw,7rem)] font-medium italic text-gradient">Intention,</span>
        <span class="a-up3 block text-[clamp(3.5rem,8vw,7rem)] font-light" style="color:rgba(245,243,239,.5)">Live With</span>
        <span class="a-up4 block text-[clamp(3.5rem,8vw,7rem)] font-medium text-ember-glow">Aura.</span>
      </h1>

      <p class="a-up3 text-pearl/45 text-[15px] leading-relaxed max-w-md mb-10 font-light">
        Curated pieces that speak to your identity. Every stitch, a statement. Every fabric, a feeling. Designed for those who refuse to blend in.
      </p>

      <div class="a-up4 flex flex-wrap gap-4">
        <a href="#" class="btn-p">
          Explore Collection
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
        </a>
        <a href="#" class="btn-s">View Lookbook</a>
      </div>

      <div class="a-up4 mt-14 flex gap-10 pt-10" style="border-top:1px solid rgba(245,243,239,.07)">
        <div><p class="font-display text-3xl font-medium text-warm">12K+</p><p class="font-heading text-[10px] tracking-[.15em] uppercase text-pearl/30 mt-1">Styles</p></div>
        <div><p class="font-display text-3xl font-medium text-warm">98%</p><p class="font-heading text-[10px] tracking-[.15em] uppercase text-pearl/30 mt-1">Satisfaction</p></div>
        <div><p class="font-display text-3xl font-medium text-warm">50K+</p><p class="font-heading text-[10px] tracking-[.15em] uppercase text-pearl/30 mt-1">Customers</p></div>
      </div>
    </div>

    <!-- Right: stacked cards -->
    <div class="hidden lg:block relative h-[600px]">
      <!-- Main image -->
      <div class="a-scale absolute right-0 top-0 w-[320px] h-[430px] overflow-hidden rounded-sm">
        <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=700&q=85" class="w-full h-full object-cover" alt="">
        <div class="absolute inset-0" style="background:linear-gradient(to top,rgba(11,11,15,.8) 0%,transparent 50%)"></div>
        <div class="absolute bottom-5 left-5 right-5">
          <span class="b-new">New Arrival</span>
          <p class="font-display text-xl text-pearl mt-2">Summer Silk Dress</p>
          <p class="text-warm text-sm mt-1">Rs. 7,850</p>
        </div>
      </div>
      <!-- Top-left image -->
      <div class="a-up2 absolute left-0 top-12 w-[180px] h-[240px] overflow-hidden rounded-sm glass-warm">
        <img src="https://images.unsplash.com/photo-1509631179647-0177331693ae?w=400&q=80" class="w-full h-full object-cover opacity-70" alt="">
      </div>
      <!-- Trending card -->
      <div class="a-up3 absolute left-4 bottom-10 glass-warm p-4 w-[220px] rounded-sm">
        <div class="flex items-center gap-2 mb-2">
          <span class="live-dot"></span>
          <span class="font-heading text-[9px] tracking-[.15em] uppercase text-sage/80">Trending Now</span>
        </div>
        <p class="text-pearl text-sm font-medium">Linen Blazer Set</p>
        <div class="flex items-center justify-between mt-2">
          <p class="text-warm text-sm">Rs. 8,200</p>
          <span class="stars">★★★★★</span>
        </div>
        <div class="mt-3 h-[2px]" style="background:rgba(245,243,239,.08);overflow:hidden;border-radius:2px">
          <div style="height:100%;width:78%;background:linear-gradient(90deg,var(--warm),var(--ember));animation:slideRight 2s ease forwards"></div>
        </div>
        <p class="font-heading text-[9px] text-pearl/30 mt-1 tracking-wider">78% sold out</p>
      </div>
      <!-- Decorative ring -->
      <div class="absolute" style="right:-30px;top:-30px;width:96px;height:96px;border-radius:50%;border:1px solid rgba(200,184,154,.1);animation:spin 30s linear infinite"></div>
    </div>
  </div>

  <!-- Scroll hint -->
  <div class="absolute bottom-10 left-1/2 -translate-x-1/2 z-10 flex flex-col items-center gap-3">
    <span class="font-heading text-[9px] tracking-[.3em] uppercase text-pearl/20">Scroll</span>
    <div class="w-px h-12" style="background:linear-gradient(to bottom,rgba(200,184,154,.4),transparent)"></div>
  </div>
</section>