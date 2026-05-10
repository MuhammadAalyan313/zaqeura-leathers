<div id="cursor"></div>
<div id="cursor-trail"></div>

<!-- Scroll bar -->
<div id="scroll-bar"></div>

<!-- Toast -->
<div x-show="toast"
  x-transition:enter="transition ease-out duration-300"
  x-transition:enter-start="opacity-0 translate-y-4"
  x-transition:enter-end="opacity-100 translate-y-0"
  x-transition:leave="transition ease-in duration-200"
  x-transition:leave-end="opacity-0"
  class="fixed bottom-8 left-1/2 -translate-x-1/2 z-[9000] glass-warm px-6 py-3 font-heading font-semibold text-[11px] tracking-widest uppercase text-warm pointer-events-none whitespace-nowrap"
  x-text="toastMsg"></div>
