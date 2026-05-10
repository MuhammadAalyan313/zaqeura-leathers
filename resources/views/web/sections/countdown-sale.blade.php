<section class="relative overflow-hidden py-28" style="background:linear-gradient(135deg,#100D0A,#1C1510,#100D0A)">
  <div class="orb w-96 h-96 bg-ember/6" style="top:-80px;right:-80px"></div>
  <div class="orb w-72 h-72 bg-warm/5" style="bottom:-40px;left:-40px"></div>

  <div class="relative max-w-4xl mx-auto px-6 text-center">
    <p class="eyebrow justify-center mb-6">Flash Sale</p>
    <h2 class="font-display text-[clamp(2.5rem,6vw,5rem)] font-light text-pearl mb-4 leading-tight">
      Biggest Sale of the <em class="text-ember-glow italic">Season</em>
    </h2>
    <p class="text-pearl/40 text-sm mb-12 max-w-md mx-auto leading-relaxed">Limited time. Limited stock. Unlimited style. Don't let your favourites slip away.</p>

    <div class="flex items-center justify-center gap-4 mb-14"
      x-data="{d:2,h:14,m:37,s:22,start(){setInterval(()=>{if(--this.s<0){this.s=59;if(--this.m<0){this.m=59;if(--this.h<0){this.h=23;this.d--}}}},1000)}}" x-init="start()">
      <div class="flex flex-col items-center">
        <div class="glass-warm w-20 h-20 flex items-center justify-center font-display text-4xl" x-text="String(d).padStart(2,'0')"></div>
        <p class="font-heading text-[9px] tracking-[.15em] uppercase text-pearl/30 mt-2">Days</p>
      </div>
      <div class="font-display text-4xl mb-4" style="color:rgba(200,184,154,.35)">:</div>
      <div class="flex flex-col items-center">
        <div class="glass-warm w-20 h-20 flex items-center justify-center font-display text-4xl" x-text="String(h).padStart(2,'0')"></div>
        <p class="font-heading text-[9px] tracking-[.15em] uppercase text-pearl/30 mt-2">Hours</p>
      </div>
      <div class="font-display text-4xl mb-4" style="color:rgba(200,184,154,.35)">:</div>
      <div class="flex flex-col items-center">
        <div class="glass-warm w-20 h-20 flex items-center justify-center font-display text-4xl" x-text="String(m).padStart(2,'0')"></div>
        <p class="font-heading text-[9px] tracking-[.15em] uppercase text-pearl/30 mt-2">Mins</p>
      </div>
      <div class="font-display text-4xl mb-4" style="color:rgba(200,184,154,.35)">:</div>
      <div class="flex flex-col items-center">
        <div class="glass-warm w-20 h-20 flex items-center justify-center font-display text-4xl" x-text="String(s).padStart(2,'0')"></div>
        <p class="font-heading text-[9px] tracking-[.15em] uppercase text-pearl/30 mt-2">Secs</p>
      </div>
    </div>

    <a href="#" class="btn-p">
      Claim Your Discount
      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
    </a>
  </div>
</section>