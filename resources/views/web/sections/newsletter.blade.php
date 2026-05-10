<section class="relative overflow-hidden py-28" style="background:linear-gradient(135deg,#0D0B09,#18140F,#0D0B09)">
  <div class="orb w-[500px] h-[500px] bg-warm/4" style="top:-160px;right:0"></div>
  <div class="orb w-[300px] h-[300px] bg-sky/3" style="bottom:0;left:0"></div>

  <div class="relative max-w-2xl mx-auto px-6 text-center">
    <p class="eyebrow justify-center mb-6">Inner Circle</p>
    <h2 class="font-display text-[clamp(2.5rem,5vw,4.5rem)] font-light leading-tight mb-4">
      Join the <em class="italic text-warm">AURA</em> World
    </h2>
    <p class="text-pearl/40 text-sm leading-relaxed mb-10 max-w-md mx-auto">
      Be first to know about new drops, exclusive sales, and style guides. No spam — ever. Unsubscribe anytime.
    </p>
    <form class="flex flex-col sm:flex-row max-w-md mx-auto" @submit.prevent="fire('Welcome to AURA ✦')">
      <input type="email" placeholder="your@email.com" class="newsletter-input flex-1">
      <button type="submit" class="btn-p whitespace-nowrap" style="cursor:none">
        Subscribe
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
      </button>
    </form>
    <p class="font-heading text-[10px] mt-4 tracking-wider" style="color:rgba(245,243,239,.2)">✦ 10% off your first order when you subscribe</p>
  </div>
</section>
