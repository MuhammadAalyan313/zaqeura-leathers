<section class="py-28 max-w-[1400px] mx-auto px-6 xl:px-10">
  <div class="text-center mb-14">
    <p class="eyebrow justify-center">Social Proof</p>
    <h2 class="font-display text-[clamp(2rem,4vw,3.5rem)] font-light">
      Loved by <em class="italic text-warm">50,000+</em> customers
    </h2>
  </div>
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    @php
    $reviews = [
      ['name'=>'Sana Mirza','loc'=>'Karachi','text'=>'Absolutely in love with the quality. Every piece feels like it was made just for me. The Silk Blouse is now my go-to for every occasion.','r'=>5,'product'=>'Silk Draped Blouse','img'=>'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?w=100&q=80'],
      ['name'=>'Aisha Khan','loc'=>'Lahore','text'=>'AURA has completely changed how I think about fashion. Sustainable, beautiful, and delivery was insanely fast. 10/10 recommend to everyone.','r'=>5,'product'=>'Linen Blazer Set','img'=>'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&q=80'],
      ['name'=>'Fatima Malik','loc'=>'Islamabad','text'=>'The packaging alone was worth it. You can tell how much thought went into every detail. My leather tote gets compliments everywhere I go.','r'=>5,'product'=>'Structured Leather Tote','img'=>'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&q=80'],
    ];
    @endphp
    @foreach($reviews as $r)
    <div class="card-t p-8 rounded-sm">
      <div class="stars mb-4">{{ str_repeat('★',$r['r']) }}</div>
      <p class="text-pearl/65 text-[14px] leading-relaxed font-light mb-6">"{{ $r['text'] }}"</p>
      <div class="glass px-3 py-1.5 inline-flex items-center gap-2 mb-6 rounded-sm">
        <svg class="w-3 h-3 text-warm" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/></svg>
        <span class="font-heading text-[10px] tracking-wider text-warm/70">{{ $r['product'] }}</span>
      </div>
      <div class="flex items-center gap-3">
        <img src="{{ $r['img'] }}" class="w-10 h-10 rounded-full object-cover" style="border:1px solid rgba(200,184,154,.2)" alt="">
        <div>
          <p class="font-heading font-semibold text-[13px] text-pearl">{{ $r['name'] }}</p>
          <p class="font-heading text-[10px] tracking-wider text-pearl/30 uppercase">{{ $r['loc'] }}</p>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</section>
