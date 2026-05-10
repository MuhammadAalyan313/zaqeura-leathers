<div class="py-5 overflow-hidden" style="border-top:1px solid rgba(245,243,239,.05);border-bottom:1px solid rgba(245,243,239,.05);background:rgba(200,184,154,.025)">
  <div style="overflow:hidden;white-space:nowrap">
    <div class="marquee-track" style="animation-duration:34s">
      @for($i=0;$i<2;$i++)
      <span class="inline-flex items-center gap-12 px-6">
        @foreach(['Premium Quality','Sustainable Fashion','Handcrafted Details','Ethical Sourcing','Modern Elegance','Timeless Design'] as $t)
        <span class="font-display italic text-2xl" style="color:rgba(245,243,239,.08)">{{ $t }}</span>
        <span class="font-display text-xl" style="color:rgba(200,184,154,.15)">✦</span>
        @endforeach
      </span>
      @endfor
    </div>
  </div>
</div>