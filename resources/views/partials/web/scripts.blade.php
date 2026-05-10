{{-- resources/views/partials/web/scripts.blade.php --}}

<script>
// ═══ CUSTOM CURSOR ═══
const cursor = document.getElementById('cursor');
const trail = document.getElementById('cursor-trail');
let mx = 0, my = 0, tx = 0, ty = 0;

document.addEventListener('mousemove', e => {
    mx = e.clientX;
    my = e.clientY;
    cursor.style.left = mx + 'px';
    cursor.style.top = my + 'px';
});

(function animate() {
    tx += (mx - tx) * 0.12;
    ty += (my - ty) * 0.12;
    trail.style.left = tx + 'px';
    trail.style.top = ty + 'px';
    requestAnimationFrame(animate);
})();

document.querySelectorAll('a,button,[style*="cursor:none"]').forEach(el => {
    el.addEventListener('mouseenter', () => document.body.classList.add('cursor-expand'));
    el.addEventListener('mouseleave', () => document.body.classList.remove('cursor-expand'));
});

// ═══ SCROLL PROGRESS BAR ═══
window.addEventListener('scroll', () => {
    const bar = document.getElementById('scroll-bar');
    const pct = (window.scrollY / (document.body.scrollHeight - window.innerHeight)) * 100;
    bar.style.width = Math.min(pct, 100) + '%';
});

// ═══ SCROLL ANIMATIONS ═══
const io = new IntersectionObserver(entries => {
    entries.forEach(e => {
        if (e.isIntersecting) e.target.style.animationPlayState = 'running';
    });
}, { threshold: 0.12 });

document.querySelectorAll('.a-up,.a-up2,.a-up3,.a-up4,.a-scale').forEach(el => {
    el.style.animationPlayState = 'paused';
    io.observe(el);
});

// ═══ USP HOVER SCALE ═══
document.querySelectorAll('.glass-warm').forEach(el => {
    el.addEventListener('mouseenter', () => el.style.transform = 'scale(1.1)');
    el.addEventListener('mouseleave', () => el.style.transform = 'scale(1)');
});
</script>

<script>
// ═══ ALPINE.JS STORE ═══
document.addEventListener('alpine:init', () => {
    Alpine.store('cart', {
        items: [],
        count: 0,
        subtotal: 0,
        shipping: 0,
        grand_total: 0,
        toast: false,
        toastMsg: '',

        async fetchCart() {
            try {
                const res = await fetch('/cart/json');
                const data = await res.json();

                this.items = data.items || [];
                this.count = data.count || 0;
                this.subtotal = data.subtotal || 0;
                this.shipping = data.shipping || 0;
                this.grand_total = data.grand_total || 0;

                console.log('Cart fetched:', this);
            } catch (e) {
                console.error('Failed to fetch cart:', e);
            }
        },

        async add(variantId, qty = 1) {
            if (!variantId) {
                this.showToast('Invalid product');
                return;
            }

            try {
                const res = await fetch('/cart/add', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        variant_id: variantId,
                        quantity: qty
                    })
                });

                if (!res.ok) {
                    const error = await res.json();
                    this.showToast(error.message || 'Failed to add to cart');
                    return;
                }

                const data = await res.json();

                // Update store
                this.items = data.items || [];
                this.count = data.count || 0;
                this.subtotal = data.subtotal || 0;
                this.shipping = data.shipping || 0;
                this.grand_total = data.grand_total || 0;

                this.showToast('Added to bag ✦');
                console.log('Added to cart:', data);

            } catch (e) {
                console.error('Add to cart error:', e);
                this.showToast('Error adding to cart');
            }
        },

        async update(id, qty) {
            if (qty < 1) return;

            try {
                const res = await fetch('/cart/update/' + id, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ quantity: qty })
                });

                const data = await res.json();

                if (data.success) {
                    this.items = data.items || [];
                    this.count = data.count || 0;
                    this.subtotal = data.subtotal || 0;
                    this.shipping = data.shipping || 0;
                    this.grand_total = data.grand_total || 0;
                }
            } catch (e) {
                console.error('Update error:', e);
            }
        },

        async remove(id) {
            try {
                const res = await fetch('/cart/remove/' + id, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json'
                    }
                });

                const data = await res.json();

                if (data.success) {
                    this.items = data.items || [];
                    this.count = data.count || 0;
                    this.subtotal = data.subtotal || 0;
                    this.shipping = data.shipping || 0;
                    this.grand_total = data.grand_total || 0;
                    this.showToast('Item removed');
                }
            } catch (e) {
                console.error('Remove error:', e);
            }
        },

        async clear() {
            if (!confirm('Clear entire cart?')) return;

            try {
                const res = await fetch('/cart/clear', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json'
                    }
                });

                const data = await res.json();

                if (data.success) {
                    this.items = [];
                    this.count = 0;
                    this.subtotal = 0;
                    this.shipping = 0;
                    this.grand_total = 0;
                    this.showToast('Cart cleared');
                }
            } catch (e) {
                console.error('Clear error:', e);
            }
        },

        showToast(msg) {
            this.toastMsg = msg;
            this.toast = true;
            setTimeout(() => this.toast = false, 2800);
        }
    });
});
</script>

@stack('scripts')