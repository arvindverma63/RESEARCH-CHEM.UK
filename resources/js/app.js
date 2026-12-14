import './bootstrap';
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
// Only the icons the site uses are bundled (the full set is ~1,600 icons and made app.js ~568 KB).
// When adding a new data-lucide="..." name anywhere in resources/views, add its PascalCase export here too.
// Includes names chosen at runtime: home categories (beaker, atom, syringe), the compliance icon map
// (flask-conical, shield-alert, user-check, scale, alert-triangle, globe-2, shield) and admin toggles (eye, eye-off, external-link).
import {
    createIcons,
    AlertCircle, AlertTriangle, ArrowLeft, ArrowRight, ArrowUpRight, Atom, Beaker, Building2, Calendar, Check, CheckCheck,
    CheckCircle, CheckCircle2, ChevronDown, ChevronRight, Clock, Cookie, Download, Edit, ExternalLink, Eye, EyeOff, FileCheck2,
    FileCode, FileText, FlaskConical, Globe2, HelpCircle, Image, Inbox, Info, Key, Landmark, LayoutDashboard, Link, Lock, LogOut,
    Mail, MailCheck, MapPin, Menu, MessageSquare, Package, PackageSearch, Pencil, Phone, Plus, PoundSterling, RefreshCw, Reply,
    Save, Scale, Search, Send, Settings, Settings2, Share2, Shield, ShieldAlert, ShieldCheck, ShoppingBag, Sparkles, Syringe, Tag,
    Trash2, Truck, Upload, UploadCloud, User, UserCheck, X,
} from 'lucide';

const icons = {
    AlertCircle, AlertTriangle, ArrowLeft, ArrowRight, ArrowUpRight, Atom, Beaker, Building2, Calendar, Check, CheckCheck,
    CheckCircle, CheckCircle2, ChevronDown, ChevronRight, Clock, Cookie, Download, Edit, ExternalLink, Eye, EyeOff, FileCheck2,
    FileCode, FileText, FlaskConical, Globe2, HelpCircle, Image, Inbox, Info, Key, Landmark, LayoutDashboard, Link, Lock, LogOut,
    Mail, MailCheck, MapPin, Menu, MessageSquare, Package, PackageSearch, Pencil, Phone, Plus, PoundSterling, RefreshCw, Reply,
    Save, Scale, Search, Send, Settings, Settings2, Share2, Shield, ShieldAlert, ShieldCheck, ShoppingBag, Sparkles, Syringe, Tag,
    Trash2, Truck, Upload, UploadCloud, User, UserCheck, X,
};

Alpine.plugin(collapse);

// ── Site-wide sale, rendered by the layout as window.__RC_SALE (null when off/ended) ──
// Times are epoch ms; serverNow corrects for a wrong clock on the visitor's device.
const SALE = window.__RC_SALE || null;
const SALE_CLOCK_OFFSET = SALE && SALE.serverNow ? SALE.serverNow - Date.now() : 0;
const serverNow = () => Date.now() + SALE_CLOCK_OFFSET;

function saleIsActive() {
    if (!SALE || !(Number(SALE.percent) > 0)) return false;
    const now = serverNow();
    return (!SALE.startsAt || now >= SALE.startsAt) && (!SALE.endsAt || now < SALE.endsAt);
}

const CART_STORAGE_KEY = 'stripe-cart';

function loadStoredCart() {
    try {
        const saved = localStorage.getItem(CART_STORAGE_KEY);
        if (saved) {
            const parsed = JSON.parse(saved);
            return Array.isArray(parsed) ? parsed : [];
        }
    } catch (e) {
        console.warn('Failed to parse cart from storage:', e);
    }
    return [];
}

function persistCart(items) {
    try {
        localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(items || []));
    } catch (e) {
        console.warn('Failed to save cart to storage:', e);
    }
}

// Global Cart & Shop Store
Alpine.store('cart', {
    items: loadStoredCart(),
    addedToast: false,
    toastMessage: '',
    _toastTimer: null,

    init() {
        if (!Array.isArray(this.items) || this.items.length === 0) {
            this.items = loadStoredCart();
        }
    },

    save() {
        persistCart(this.items);
    },

    count() {
        return (this.items || []).reduce((sum, item) => sum + (Number(item.quantity) || 1), 0);
    },

    subtotal() {
        return (this.items || []).reduce((sum, item) => sum + ((Number(item.price) || 0) * (Number(item.quantity) || 1)), 0);
    },

    isSarm(item) {
        const sarmsSlugs = ['mk-677-ibutamoren', 'rad-140-testolone', 'yk-11-myostine', 'lgd-4033-ligandrol', 'mk-2866-ostarine', 'gw-501516-cardarine'];
        const idStr = String(item.id || '');
        return idStr.startsWith('sarm-') || sarmsSlugs.some(s => idStr.includes(s)) || item.category === 'sarms';
    },

    sarmsItems() {
        return (this.items || []).filter(i => this.isSarm(i));
    },

    vialItems() {
        return (this.items || []).filter(i => !this.isSarm(i));
    },

    sarmsQty() {
        return this.sarmsItems().reduce((s, i) => s + (Number(i.quantity) || 1), 0);
    },

    vialQty() {
        return this.vialItems().reduce((s, i) => s + (Number(i.quantity) || 1), 0);
    },

    // ── Site-wide sale (Admin → Settings). Cart items keep the list price; the sale is a discount line.
    // Same rounding as App\Services\SaleService / OrderPricing, which price the order on the server.
    salePct() {
        return saleIsActive() ? Number(SALE.percent) || 0 : 0;
    },

    saleName() {
        return (SALE && SALE.name) || 'Sale';
    },

    salePrice(pence) {
        const p = Number(pence) || 0;
        const pct = this.salePct();
        return pct > 0 ? Math.round(p * (100 - pct) / 100) : p;
    },

    saleDiscount() {
        return (this.items || []).reduce((s, i) => {
            const p = Number(i.price) || 0;
            return s + (p - this.salePrice(p)) * (Number(i.quantity) || 1);
        }, 0);
    },

    formatPrice(pence) {
        const p = Number(pence) || 0;
        return '£' + (p / 100).toFixed(p % 100 ? 2 : 0);
    },

    // Group totals after the sale: multi-buy percentages apply to the sale-priced amount.
    sarmsSubtotal() {
        return this.sarmsItems().reduce((s, i) => s + (this.salePrice(i.price) * (Number(i.quantity) || 1)), 0);
    },

    vialSubtotal() {
        return this.vialItems().reduce((s, i) => s + (this.salePrice(i.price) * (Number(i.quantity) || 1)), 0);
    },

    // Multi-buy applies outside a sale, and during one unless the admin set it not to stack.
    multibuyOn() {
        return !saleIsActive() || SALE.stack !== false;
    },

    sarmsPct() {
        if (!this.multibuyOn()) return 0;
        const q = this.sarmsQty();
        return q >= 6 ? 20 : q >= 3 ? 10 : 0;
    },

    vialPct() {
        if (!this.multibuyOn()) return 0;
        const q = this.vialQty();
        return q >= 10 ? 20 : q >= 5 ? 10 : 0;
    },

    sarmsDiscount() {
        return Math.round(this.sarmsSubtotal() * this.sarmsPct() / 100);
    },

    vialDiscount() {
        return Math.round(this.vialSubtotal() * this.vialPct() / 100);
    },

    totalDiscount() {
        return this.saleDiscount() + this.sarmsDiscount() + this.vialDiscount();
    },

    discountedTotal() {
        return Math.max(0, this.subtotal() - this.totalDiscount());
    },

    shippingFee() {
        return this.discountedTotal() >= 5000 ? 0 : 650;
    },

    finalTotal() {
        return this.discountedTotal() + this.shippingFee();
    },

    formatMoney(pence) {
        return '£' + ((Number(pence) || 0) / 100).toFixed(2);
    },

    addToCart(item) {
        if (!item || !item.id) return;
        const qty = Number(item.quantity) || 1;
        const itemId = String(item.id);
        const existing = this.items.find(i => String(i.id) === itemId);

        if (existing) {
            existing.quantity = (Number(existing.quantity) || 1) + qty;
        } else {
            this.items.push({
                id: itemId,
                name: item.name || 'Research Compound',
                price: parseInt(item.price, 10) || 0,
                currency: item.currency || 'gbp',
                priceId: itemId,
                quantity: qty,
                image: item.image || null,
                category: item.category || ''
            });
        }

        this.save();
        this.showToast(`${item.name || 'Item'} added to cart`);
    },

    updateQuantity(id, quantity) {
        const itemId = String(id);
        const idx = this.items.findIndex(i => String(i.id) === itemId);
        if (idx !== -1) {
            const q = Number(quantity);
            if (q <= 0) {
                this.items.splice(idx, 1);
            } else {
                this.items[idx].quantity = q;
            }
            this.save();
        }
    },

    removeFromCart(id) {
        const itemId = String(id);
        this.items = this.items.filter(i => String(i.id) !== itemId);
        this.save();
    },

    clearCart() {
        this.items = [];
        this.save();
    },

    showToast(msg) {
        this.toastMessage = msg;
        this.addedToast = true;
        if (this._toastTimer) {
            clearTimeout(this._toastTimer);
        }
        this._toastTimer = setTimeout(() => {
            this.addedToast = false;
        }, 3500);
    }
});

// Global PWA Store
Alpine.store('pwa', {
    deferredPrompt: null,
    isInstallable: false,
    isInstalled: false,
    isIOS: false,
    isMobile: false,
    showIOSModal: false,
    showFallbackModal: false,
    dismissed: false,

    init() {
        try {
            const isStandalone = (window.matchMedia && window.matchMedia('(display-mode: standalone)').matches)
                || window.navigator.standalone === true
                || document.referrer.includes('android-app://');
            this.isInstalled = !!isStandalone;

            this.dismissed = localStorage.getItem('rc_pwa_dismissed') === '1';

            const ua = (navigator.userAgent || '').toLowerCase();
            this.isIOS = /iphone|ipad|ipod/.test(ua) && !window.MSStream;
            this.isMobile = /android|iphone|ipad|ipod|mobile|phone/i.test(ua) || (window.innerWidth <= 768);

            // Listen for beforeinstallprompt (Chromium / Android)
            window.addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                this.deferredPrompt = e;
                this.isInstallable = true;
            });

            // Listen for appinstalled
            window.addEventListener('appinstalled', () => {
                this.isInstalled = true;
                this.isInstallable = false;
                this.deferredPrompt = null;
                try {
                    localStorage.setItem('rc_pwa_installed', '1');
                } catch (e) {}
            });
        } catch (e) {
            console.warn('[PWA] Store init error:', e);
        }
    },

    async install() {
        if (this.deferredPrompt) {
            try {
                this.deferredPrompt.prompt();
                const choice = await this.deferredPrompt.userChoice;
                if (choice && choice.outcome === 'accepted') {
                    this.isInstalled = true;
                }
                this.deferredPrompt = null;
                this.isInstallable = false;
            } catch (err) {
                console.warn('[PWA] Prompt error:', err);
            }
        } else if (this.isIOS) {
            this.showIOSModal = true;
        } else {
            this.showFallbackModal = true;
        }
    },

    dismiss() {
        this.dismissed = true;
        try {
            localStorage.setItem('rc_pwa_dismissed', '1');
        } catch (e) {}
    }
});

// ── Sale countdown banner (Amazon-style DD:HH:MM:SS) ──
Alpine.data('saleCountdown', () => ({
    sale: SALE,
    phase: 'hidden', // 'upcoming' | 'active' | 'hidden'
    parts: { d: '00', h: '00', m: '00', s: '00' },
    _timer: null,

    init() {
        if (!this.sale) return;
        this.tick();
        this._timer = setInterval(() => this.tick(), 1000);
    },

    destroy() {
        clearInterval(this._timer);
    },

    tick() {
        const s = this.sale;
        const now = serverNow();
        let phase = 'hidden';
        let target = null;
        if (s.startsAt && now < s.startsAt) {
            phase = 'upcoming';
            target = s.startsAt;
        } else if (!s.endsAt || now < s.endsAt) {
            phase = 'active';
            target = s.endsAt;
        }

        // Crossing the start or end: reload once so server-rendered prices and totals switch over.
        if (this.phase !== 'hidden' && phase !== this.phase) {
            clearInterval(this._timer);
            try {
                const last = Number(sessionStorage.getItem('rc_sale_reload') || 0);
                if (Date.now() - last > 10000) {
                    sessionStorage.setItem('rc_sale_reload', String(Date.now()));
                    window.location.reload();
                    return;
                }
            } catch (e) {}
        }
        this.phase = phase;

        const left = target ? Math.max(0, target - now) : 0;
        const pad = (n) => String(n).padStart(2, '0');
        this.parts = {
            d: pad(Math.floor(left / 86400000)),
            h: pad(Math.floor(left / 3600000) % 24),
            m: pad(Math.floor(left / 60000) % 60),
            s: pad(Math.floor(left / 1000) % 60),
        };
    },

    get hasTarget() {
        return this.phase === 'upcoming' || !!(this.sale && this.sale.endsAt);
    },
}));

// ── Admin → Settings → Sale: show/enter start & end in the admin's own timezone ──
Alpine.data('saleAdminTimes', () => ({
    tz: 'UTC',
    init() {
        try {
            this.tz = Intl.DateTimeFormat().resolvedOptions().timeZone || 'UTC';
        } catch (e) {}
        const pad = (n) => String(n).padStart(2, '0');
        this.$el.querySelectorAll('input[data-utc-ms]').forEach((input) => {
            const d = new Date(Number(input.dataset.utcMs));
            if (!isNaN(d)) {
                input.value = `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
            }
        });
    },
}));

// ── First-visit sale announcement (once per sale per browser; after the age gate and cookie choice) ──
Alpine.data('salePopup', () => ({
    open: false,
    key: '',
    init() {
        if (!SALE) return;
        this.key = 'rc_sale_popup_' + (SALE.startsAt || SALE.endsAt || SALE.name);
        let seen = false;
        try { seen = localStorage.getItem(this.key) === '1'; } catch (e) {}
        if (seen) return;
        const ready = () => {
            try {
                return !!localStorage.getItem('rc_age_verified') && !!localStorage.getItem('rc_cookie_consent');
            } catch (e) { return true; }
        };
        // Appears 5 seconds after the page loads; for a first visit, not before the age gate and the
        // cookie choice are done (then at the 5-second mark, or shortly after the choice if that came later).
        const DELAY_MS = 5000;
        const show = (minDelay) => {
            const wait = Math.max(minDelay, DELAY_MS - performance.now());
            setTimeout(() => { if (ready() && !this.open) this.show(); }, wait);
        };
        if (ready()) show(0);
        window.addEventListener('rc-age-confirmed', () => show(700));
        window.addEventListener('rc-cookie-decided', () => show(500));
    },
    show() {
        this.open = true;
        try { localStorage.setItem(this.key, '1'); } catch (e) {}
        this.$nextTick(() => { const b = this.$refs.primary; if (b) b.focus({ preventScroll: true }); });
    },
    close() {
        this.open = false;
    },
    dateLabel(ms) {
        if (!ms) return '';
        try {
            return new Intl.DateTimeFormat('en-GB', {
                weekday: 'short', day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit', timeZone: 'Europe/London',
            }).format(new Date(ms)) + ' UK time';
        } catch (e) {
            return new Date(ms).toUTCString();
        }
    },
}));

// ── Festive snow: one fixed canvas, pointer-events none, skipped for reduced motion ──
function startSnow() {
    if (!SALE || !SALE.theme) return;
    const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)');
    if (reduce && reduce.matches) return;

    const canvas = document.createElement('canvas');
    canvas.className = 'rc-snow';
    canvas.setAttribute('aria-hidden', 'true');
    document.body.appendChild(canvas);
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let w = 0, h = 0, flakes = [], raf = 0, last = 0;
    const dpr = Math.min(window.devicePixelRatio || 1, 1.5);

    const make = (top) => ({
        x: Math.random() * w,
        y: top ? -10 : Math.random() * h,
        r: 1 + Math.random() * 2.6,
        vy: 18 + Math.random() * 42,   // px per second
        sway: 8 + Math.random() * 18,
        phase: Math.random() * Math.PI * 2,
        a: 0.45 + Math.random() * 0.45,
    });

    const resize = () => {
        w = window.innerWidth;
        h = window.innerHeight;
        canvas.width = Math.round(w * dpr);
        canvas.height = Math.round(h * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        // Fewer flakes on small screens: ~28 on a phone, up to 80 on a wide desktop.
        const target = Math.round(Math.min(80, Math.max(28, w / 20)));
        while (flakes.length < target) flakes.push(make(false));
        flakes.length = target;
    };

    const frame = (t) => {
        const dt = Math.min(0.05, (t - (last || t)) / 1000);
        last = t;
        ctx.clearRect(0, 0, w, h);
        // Pale ice-blue rather than white: most of the site is white, so white flakes would vanish.
        ctx.fillStyle = '#b9d2f0';
        for (const f of flakes) {
            f.y += f.vy * dt;
            f.phase += dt;
            const x = f.x + Math.sin(f.phase) * f.sway;
            if (f.y > h + 10) Object.assign(f, make(true));
            ctx.globalAlpha = f.a;
            ctx.beginPath();
            ctx.arc(x, f.y, f.r, 0, Math.PI * 2);
            ctx.fill();
        }
        ctx.globalAlpha = 1;
        raf = requestAnimationFrame(frame);
    };

    const start = () => { if (!raf) { last = 0; raf = requestAnimationFrame(frame); } };
    const stop = () => { cancelAnimationFrame(raf); raf = 0; };

    resize();
    window.addEventListener('resize', resize, { passive: true });
    document.addEventListener('visibilitychange', () => (document.hidden ? stop() : start()));
    if (reduce && reduce.addEventListener) {
        reduce.addEventListener('change', (e) => { if (e.matches) { stop(); canvas.remove(); } });
    }
    start();
}

window.Alpine = Alpine;
Alpine.start();

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', startSnow);
} else {
    startSnow();
}

// Initialize Lucide icons on page load once safely
window.refreshIcons = () => {
    try {
        createIcons({ icons });
    } catch (e) {
        // Safe fallback
    }
};

document.addEventListener('DOMContentLoaded', () => {
    window.refreshIcons();
});
