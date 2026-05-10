<footer style="background:#060508;border-top:1px solid rgba(245,243,239,.05)" class="pt-20 pb-10">
  <div class="max-w-[1400px] mx-auto px-6 xl:px-10">
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-10 mb-16">
      <div class="col-span-2">
        <p class="font-display text-4xl font-medium tracking-[.3em] text-gradient uppercase mb-5">AURA</p>
        <p class="text-sm leading-relaxed max-w-xs mb-6" style="color:rgba(245,243,239,.3)">Premium fashion for the intentional. Every piece tells a story — make it yours.</p>
        <div class="flex gap-3">
          @foreach(['IN','TK','PI','YT'] as $s)
          <a href="#" class="glass w-9 h-9 flex items-center justify-center rounded-sm hover:border-warm/30 transition-colors" style="cursor:none">
            <span class="font-heading text-[9px] font-bold tracking-widest" style="color:rgba(245,243,239,.4)">{{ $s }}</span>
          </a>
          @endforeach
        </div>
      </div>
      @php $cols=['Shop'=>['New Arrivals','Women','Men','Accessories','Footwear','Sale'],'Account'=>['My Orders','Wishlist','Track Order','Returns','Size Guide'],'Info'=>['About AURA','Sustainability','Careers','Press Kit','Contact'],'Support'=>['Help Centre','Shipping','Payments','Privacy','Terms']]; @endphp
      @foreach($cols as $h=>$ls)
      <div>
        <p class="font-heading font-bold text-[11px] tracking-[.18em] uppercase mb-5" style="color:rgba(245,243,239,.5)">{{ $h }}</p>
        <ul class="space-y-3">
          @foreach($ls as $l)
          <li><a href="#" class="text-[13px] transition-colors hover:text-warm" style="color:rgba(245,243,239,.35);cursor:none">{{ $l }}</a></li>
          @endforeach
        </ul>
      </div>
      @endforeach
    </div>

    <div class="line mb-8"></div>

    <div class="flex flex-col lg:flex-row items-center justify-between gap-4">
      <p class="font-heading text-[11px] tracking-wider" style="color:rgba(245,243,239,.2)">© 2025 AURA Store, Karachi. All rights reserved.</p>
      <div class="flex items-center gap-2">
        <span class="font-heading text-[10px] tracking-wider mr-2 uppercase" style="color:rgba(245,243,239,.2)">We Accept</span>
        @foreach(['VISA','MC','JazzCash','EasyPaisa','COD'] as $pm)
        <span class="glass font-heading font-bold text-[9px] tracking-wider px-2.5 py-1.5" style="color:rgba(245,243,239,.35)">{{ $pm }}</span>
        @endforeach
      </div>
    </div>
  </div>
</footer>