{{-- resources/views/web/payment-success.blade.php --}}
@extends('layouts.web')

@section('title', 'Order Confirmed — AURA')

@section('content')

<div class="min-h-screen flex items-center justify-center px-6 py-20"
     x-data="{
        show: false,
        step: 0
     }"
     x-init="
        setTimeout(() => show = true, 100);
        setTimeout(() => step = 1, 600);
        setTimeout(() => step = 2, 1200);
     ">

    {{-- Confetti Animation (CSS) --}}
    <style>
        @keyframes confetti-fall {
            0% {
                opacity: 1;
                transform: translateY(0) rotate(0deg);
            }
            100% {
                opacity: 0;
                transform: translateY(500px) rotate(720deg);
            }
        }

        .confetti {
            position: fixed;
            pointer-events: none;
            z-index: -1;
        }

        .confetti-piece {
            animation: confetti-fall 3s ease-in forwards;
        }

        @media (prefers-reduced-motion: reduce) {
            .confetti-piece {
                display: none;
            }
        }
    </style>

    {{-- Main Content --}}
    <div class="max-w-2xl w-full"
         x-show="show"
         x-transition:enter="transition ease-out duration-700"
         x-transition:enter-start="opacity-0 translate-y-10"
         x-transition:enter-end="opacity-100 translate-y-0">

        {{-- Success Icon with Animation --}}
        <div class="flex justify-center mb-12">
            <div class="relative">
                {{-- Pulsing ring --}}
                <div class="absolute inset-0 rounded-full"
                     style="background:rgba(123,158,135,.15);animation:pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;animation-delay:0s"></div>
                <div class="absolute inset-0 rounded-full"
                     style="background:rgba(123,158,135,.1);animation:pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;animation-delay:0.5s"></div>

                {{-- Success circle --}}
                <div class="w-28 h-28 rounded-full flex items-center justify-center relative"
                     style="background:rgba(123,158,135,.12);border:2px solid rgba(123,158,135,.3)">
                    <svg class="w-12 h-12 text-sage" :style="step >= 1 ? 'opacity: 1; transform: scale(1)' : 'opacity: 0; transform: scale(0.5)'" 
                         style="transition: all 0.6s cubic-bezier(0.22,1,.36,1)" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Main Heading --}}
        <div class="text-center mb-8">
            <p class="eyebrow justify-center mb-4">
                <span class="inline-flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-sage" :style="step >= 1 ? 'opacity: 1' : 'opacity: 0'" style="transition: opacity 0.6s"></span>
                    Order Confirmed
                    <span class="w-2 h-2 rounded-full bg-sage" :style="step >= 1 ? 'opacity: 1' : 'opacity: 0'" style="transition: opacity 0.6s"></span>
                </span>
            </p>
            <h1 class="font-display text-[clamp(2.5rem,5vw,4.5rem)] font-light leading-tight mb-6">
                Thank You for<br>
                <em class="italic text-warm">Your Order!</em>
            </h1>
            <p class="font-heading text-[13px] leading-relaxed max-w-md mx-auto"
               style="color:rgba(245,243,239,.45)">
                Your payment was successful and your order is now being processed. You'll receive a confirmation email shortly with tracking information.
            </p>
        </div>

        {{-- Order Summary Card --}}
        <div class="glass-warm p-8 rounded-sm mb-10"
             :style="step >= 2 ? 'opacity: 1; transform: translateY(0)' : 'opacity: 0; transform: translateY(20px)'"
             style="transition: all 0.6s cubic-bezier(0.22,1,.36,1) 0.3s">

            <div class="grid grid-cols-3 gap-6 text-center mb-8 pb-8" style="border-bottom:1px solid rgba(245,243,239,.08)">
                {{-- Order Number --}}
                <div>
                    <p class="font-heading text-[10px] tracking-widest uppercase mb-2" style="color:rgba(245,243,239,.3)">Order Number</p>
                    <p class="font-heading font-bold text-[14px] text-pearl">#{{ Str::upper(Str::random(10)) }}</p>
                </div>

                {{-- Order Date --}}
                <div>
                    <p class="font-heading text-[10px] tracking-widest uppercase mb-2" style="color:rgba(245,243,239,.3)">Order Date</p>
                    <p class="font-heading font-bold text-[14px] text-pearl">{{ now()->format('M d, Y') }}</p>
                </div>

                {{-- Estimated Delivery --}}
                <div>
                    <p class="font-heading text-[10px] tracking-widest uppercase mb-2" style="color:rgba(245,243,239,.3)">Est. Delivery</p>
                    <p class="font-heading font-bold text-[14px] text-sage">3–5 Days</p>
                </div>
            </div>

            {{-- Order Status Timeline --}}
            <div class="space-y-4">
                @foreach([
                    ['icon'=>'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z','title'=>'Payment Confirmed','desc'=>'Your payment has been verified','active'=>true],
                    ['icon'=>'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25m0-9l-9 5.25m0-9V4.75c0-.621.504-1.125 1.125-1.125h15.75c.621 0 1.125.504 1.125 1.125v15.75c0 .621-.504 1.125-1.125 1.125H2.625A1.125 1.125 0 0 1 1.5 19.875V4.875c0-.621.504-1.125 1.125-1.125h15.75','title'=>'Order Processing','desc'=>'We\'re preparing your items','active'=>false],
                    ['icon'=>'M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12','title'=>'Out for Delivery','desc'=>'Your package is on its way','active'=>false],
                ] as $s)
                <div class="flex gap-4 items-start">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0"
                         style="background:{{ $s['active'] ? 'rgba(123,158,135,.2)' : 'rgba(245,243,239,.06)' }};border:1px solid {{ $s['active'] ? 'rgba(123,158,135,.4)' : 'rgba(245,243,239,.08)' }}">
                        <svg class="w-4 h-4" :style="$el.parentElement.style.background.includes('123') ? 'color:#7B9E87' : 'color:rgba(245,243,239,.3)'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $s['icon'] }}"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="font-heading font-bold text-[12px] text-pearl">{{ $s['title'] }}</p>
                        <p class="font-heading text-[11px] leading-relaxed mt-1" style="color:rgba(245,243,239,.4)">{{ $s['desc'] }}</p>
                    </div>
                    @if($s['active'])
                    <span class="b-new text-[9px] flex-shrink-0">Active</span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col sm:flex-row gap-4 justify-center mb-8">
            <a href="{{ route('dashboard') }}" class="btn-p justify-center px-8" style="cursor:none">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/>
                </svg>
                View My Orders
            </a>
            <a href="{{ route('products.index') }}" class="btn-s justify-center px-8" style="cursor:none">
                Continue Shopping
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                </svg>
            </a>
        </div>

        {{-- Email Confirmation --}}
        <div class="text-center p-5 rounded-sm" style="background:rgba(245,243,239,.02);border:1px solid rgba(245,243,239,.06)">
            <svg class="w-4 h-4 mx-auto mb-2" style="color:rgba(200,184,154,.5)" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <p class="font-heading text-[10px] tracking-wider" style="color:rgba(245,243,239,.35)">
                Confirmation email sent to <span class="text-warm">{{ auth()->user()->email }}</span>
            </p>
            <p class="font-heading text-[9px] tracking-widest uppercase mt-2" style="color:rgba(245,243,239,.2)">
                Check your email for order details and tracking
            </p>
        </div>

        {{-- Brand Footer --}}
        <p class="font-display italic text-warm/30 text-xl mt-12 text-center">
            Thank you for choosing AURA ✦
        </p>

    </div>
</div>

<script>
    // Confetti Animation
    function createConfetti() {
        const colors = ['#C8B89A', '#E8643A', '#7B9E87', '#5B8FD4'];
        const confettiCount = 50;

        for (let i = 0; i < confettiCount; i++) {
            const confetti = document.createElement('div');
            confetti.className = 'confetti-piece';
            confetti.style.left = Math.random() * 100 + '%';
            confetti.style.top = '-10px';
            confetti.style.width = Math.random() * 10 + 5 + 'px';
            confetti.style.height = confetti.style.width;
            confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
            confetti.style.borderRadius = Math.random() > 0.5 ? '50%' : '0';
            confetti.style.opacity = Math.random();
            confetti.style.animationDelay = Math.random() * 0.5 + 's';

            document.body.appendChild(confetti);

            setTimeout(() => confetti.remove(), 3000);
        }
    }

    // Trigger confetti after a short delay
    setTimeout(createConfetti, 800);
</script>

@endsection