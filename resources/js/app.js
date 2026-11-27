import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, { LANGUAGES, formatCurrency, formatCompact, formatDate, fromNow } from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (dashboardPage(), ordersPage(), …) são funções
// declaradas num <script>, fora do escopo de expressão do Alpine — que é onde
// o with(scope) coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // zustand persist wraps state in { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const RT = window.RT || {};

// Short locale-aware time (mirror restaurant/react src/lib/format.ts formatTime)
const LOCALE_MAP = { 'pt-BR': 'pt-BR', en: 'en-US', es: 'es-ES' };
function formatTime(iso, lang) {
  const locale = LOCALE_MAP[lang] || LOCALE_MAP['pt-BR'];
  return new Intl.DateTimeFormat(locale, { hour: '2-digit', minute: '2-digit' }).format(new Date(iso));
}

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch the reactive `ui.lang` inside each magic so x-text/x-bind re-run when
// the language changes (keeps the whole UI reactive to language switching).
Alpine.magic('t', () => (key, params) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.t(key, params);
});
Alpine.magic('price', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('currency', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCompact(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDate(iso, i18n.lang);
});
Alpine.magic('time', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatTime(iso, i18n.lang);
});
Alpine.magic('fromNow', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return fromNow(iso, i18n.lang);
});
Alpine.magic('lang', () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.lang;
});

// ─── UI store — key: rt-ui (theme, sidebar, cart drawer, toasts, cookies) ────
let toastId = 0;
const savedUi = load('rt-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  cartDrawerOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('rt-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  openCartDrawer() {
    this.cartDrawerOpen = true;
  },
  closeCartDrawer() {
    this.cartDrawerOpen = false;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 3500) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — key: rt-auth (mirror restaurant/react stores/auth.ts) ──────
export const DEMO_CREDENTIALS = { email: 'admin@restaurante.com', password: 'demo123' };

Alpine.store('auth', {
  user: load('rt-auth', { user: null }).user ?? null,

  init() {
    if (RT.user && !this.user) {
      this.user = RT.user;
    }
    Alpine.effect(() => {
      this.user;
      save('rt-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── Restaurant data store — key: rt-data (mirror stores/restaurant.ts) ──────
const MENU = () => RT.menu || [];
const getItem = (slug) => MENU().find((i) => i.slug === slug);
const getItemById = (id) => MENU().find((i) => i.id === id);
const ORDER_FLOW = ['received', 'preparing', 'ready', 'on_the_way', 'delivered'];

function nextStatus(status, type) {
  const flow = type === 'pickup' ? ORDER_FLOW.filter((s) => s !== 'on_the_way') : ORDER_FLOW;
  const i = flow.indexOf(status);
  if (i < 0 || i >= flow.length - 1) return null;
  return flow[i + 1];
}

// Curated Unsplash set — food/restaurant (IDs verificados).
const _RT_IMG = {
  food: ['1414235077428-338989a2e8c0', '1559339352-11d035aa65de', '1567620905732-2d1ec7ab7445', '1482049016688-2d3e1b311543', '1484980972926-edee96e0960d', '1546069901-ba9599a7e63c', '1473093226795-af9932fe5856', '1504754524776-8f4f37790ca0', '1513104890138-7c749659a591', '1529193591184-b1d58069ecdd', '1519984388953-d2406bc725e1', '1494390248081-4e521a5940db'],
  people: ['1500648767791-00dcc994a43e', '1494790108377-be9c29b29330', '1507003211169-0a1dd7228f2d', '1438761681033-6461ffad8d80', '1633332755192-727a05c4013d', '1573496359142-b8d87734a5a2'],
};
function _rtImgHash(s) { s = String(s); let h = 0; for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0; return h; }
function _rtImgCat(seed) { const s = String(seed).toLowerCase(); return /agent|client|user|person|team|member|author|testi|review|avatar|profile|staff/.test(s) ? 'people' : 'food'; }
const img = (seed) => { const ids = _RT_IMG[_rtImgCat(seed)]; return `https://images.unsplash.com/photo-${ids[_rtImgHash(seed + '-0') % ids.length]}?w=640&h=480&fit=crop&q=70&auto=format`; };
let itemSeq = 1000;
let orderSeq = 4826;

const savedData = load('rt-data', {});
Alpine.store('rt', {
  items: savedData.items ?? (RT.menu || []),
  orders: savedData.orders ?? (RT.orders || []),

  init() {
    Alpine.effect(() => {
      this.items.length;
      this.orders.length;
      save('rt-data', { items: this.items, orders: this.orders });
    });
  },

  // ── Menu management ──
  addItem(data) {
    const id = ++itemSeq;
    const item = {
      ...data,
      id,
      image: img(data.slug || `item${id}`),
      rating: 4.5,
      prepMinutes: 20,
      options: [],
      addOns: [],
      related: [],
    };
    this.items.unshift(item);
    return item;
  },
  updateItem(id, patch) {
    const i = this.items.find((x) => x.id === id);
    if (i) Object.assign(i, patch);
  },
  toggleAvailable(id) {
    const i = this.items.find((x) => x.id === id);
    if (i) i.available = !i.available;
  },
  removeItem(id) {
    const idx = this.items.findIndex((i) => i.id === id);
    if (idx !== -1) this.items.splice(idx, 1);
  },

  // ── Orders / KDS ──
  advanceOrderStatus(code) {
    const o = this.orders.find((x) => x.code === code);
    if (!o) return;
    const next = nextStatus(o.status, o.type);
    if (next) o.status = next;
  },
  placeOrder(input) {
    const code = `RT-${++orderSeq}`;
    const order = {
      code,
      type: input.type,
      status: 'received',
      customer: input.customer,
      phone: input.phone,
      address: input.address,
      lines: input.lines.map((l) => ({
        itemId: l.itemId,
        nameKey: l.nameKey,
        qty: l.qty,
        unitPrice: l.unitPrice,
        options: l.options,
        addOns: l.addOns,
        note: l.note,
      })),
      subtotal: input.subtotal,
      deliveryFee: input.deliveryFee,
      discount: input.discount,
      total: input.total,
      createdAt: new Date().toISOString(),
      etaMinutes: input.type === 'delivery' ? 45 : 25,
      paymentMethod: input.paymentMethod,
    };
    this.orders.unshift(order);
    return order;
  },
});

// ─── Cart store — key: rt-cart (mirror stores/cart.ts) ───────────────────────
export const COUPONS = {
  RESTA10: { code: 'RESTA10', percent: 0.1 },
  DELIVERY20: { code: 'DELIVERY20', percent: 0.2 },
};
export const DELIVERY_FEE = 9.9;

/** Unit price for a configured item: base + option deltas + add-on prices. */
export function computeUnitPrice(item, options, addOns) {
  let price = item.price;
  for (const group of item.options || []) {
    const chosen = options[group.id];
    const choice = (group.choices || []).find((c) => c.id === chosen);
    if (choice) price += choice.priceDelta;
  }
  for (const id of addOns) {
    const add = (item.addOns || []).find((a) => a.id === id);
    if (add) price += add.price;
  }
  return price;
}

/** Stable key so identical configurations stack into one line. */
function lineKey(itemId, options, addOns, note) {
  const opt = Object.entries(options).sort().map(([k, v]) => `${k}:${v}`).join(',');
  const add = [...addOns].sort().join(',');
  return [itemId, opt, add, note.trim().toLowerCase()].join('|');
}

const savedCart = load('rt-cart', {});
Alpine.store('cart', {
  items: savedCart.items ?? [],
  orderType: savedCart.orderType ?? 'delivery',
  coupon: savedCart.coupon ?? null,

  init() {
    Alpine.effect(() => {
      this.items.length;
      this.orderType;
      this.coupon;
      // touch nested qty so persistence catches quantity changes
      this.items.forEach((i) => i.qty);
      save('rt-cart', { items: this.items, orderType: this.orderType, coupon: this.coupon });
    });
  },

  addConfigured({ item, options, addOns, note, qty }) {
    const unitPrice = computeUnitPrice(item, options, addOns);
    const id = lineKey(item.id, options, addOns, note);
    const existing = this.items.find((i) => i.id === id);
    if (existing) {
      existing.qty += qty;
    } else {
      this.items.push({
        id,
        itemId: item.id,
        slug: item.slug,
        nameKey: item.slug,
        image: item.image,
        basePrice: item.price,
        options,
        addOns,
        note,
        qty,
        unitPrice,
      });
    }
  },
  removeItem(id) {
    const i = this.items.findIndex((x) => x.id === id);
    if (i !== -1) this.items.splice(i, 1);
  },
  setQty(id, qty) {
    const i = this.items.find((x) => x.id === id);
    if (i) i.qty = Math.max(1, qty);
  },
  increment(id) {
    const i = this.items.find((x) => x.id === id);
    if (i) this.setQty(id, i.qty + 1);
  },
  decrement(id) {
    const i = this.items.find((x) => x.id === id);
    if (i) this.setQty(id, i.qty - 1);
  },
  clear() {
    this.items = [];
    this.coupon = null;
  },
  setOrderType(type) {
    this.orderType = type;
  },
  applyCoupon(code) {
    const found = COUPONS[code.trim().toUpperCase()];
    if (!found) return false;
    this.coupon = found;
    return true;
  },
  removeCoupon() {
    this.coupon = null;
  },

  get count() {
    return this.items.reduce((s, i) => s + i.qty, 0);
  },
  get subtotal() {
    return this.items.reduce((s, i) => s + i.unitPrice * i.qty, 0);
  },
  get discount() {
    return this.coupon ? this.subtotal * this.coupon.percent : 0;
  },
  get deliveryFee() {
    if (this.orderType === 'pickup') return 0;
    return this.items.length ? DELIVERY_FEE : 0;
  },
  get total() {
    return Math.max(0, this.subtotal - this.discount + this.deliveryFee);
  },
});

// ─── Shared helpers exposed to Alpine x-data components ──────────────────────
const TAGS = ['veg', 'picante', 'novo'];

window.rtHelpers = {
  categories: () => RT.categories || [],
  statusMeta: () => RT.statusMeta || {},
  orderFlow: () => ORDER_FLOW,
  tags: () => TAGS,
  getItem,
  getItemById,
  nextStatus,
  computeUnitPrice,
  defaultOptions(item) {
    const out = {};
    if (!item) return out;
    for (const g of item.options || []) {
      if (g.required && g.choices && g.choices[0]) out[g.id] = g.choices[0].id;
    }
    return out;
  },
  // Build a localized "Médio · borda · bacon" string (mirror lib/cartLabels.ts)
  describeConfig(options, addOns) {
    const parts = [];
    for (const choiceId of Object.values(options || {})) {
      parts.push(i18n.t(`menu.choices.${choiceId}`));
    }
    for (const id of addOns || []) {
      parts.push(i18n.t(`menu.addons.${id}`));
    }
    return parts.join(' · ');
  },
  filterMenu(items, f, names = {}) {
    let out = items;
    if (f.category && f.category !== 'all') out = out.filter((i) => i.category === f.category);
    if (f.veg) out = out.filter((i) => (i.tags || []).includes('veg'));
    if (f.maxPrice != null) out = out.filter((i) => i.price <= f.maxPrice);
    if (f.query) {
      const q = f.query.trim().toLowerCase();
      out = out.filter(
        (i) => i.slug.toLowerCase().includes(q) || (names[i.slug] || '').toLowerCase().includes(q)
      );
    }
    return out;
  },
  relatedItems(item, all, limit = 3) {
    const byId = (item.related || []).map((id) => getItemById(id)).filter(Boolean);
    if (byId.length >= limit) return byId.slice(0, limit);
    const sameCat = all.filter(
      (i) => i.category === item.category && i.id !== item.id && !(item.related || []).includes(i.id)
    );
    return [...byId, ...sameCat].slice(0, limit);
  },
  popularItems(items, limit = 6) {
    return [...items].filter((i) => i.available).sort((a, b) => b.rating - a.rating).slice(0, limit);
  },
  ordersByStatus(orders) {
    return {
      received: orders.filter((o) => o.status === 'received'),
      preparing: orders.filter((o) => o.status === 'preparing'),
      ready: orders.filter((o) => o.status === 'ready'),
      on_the_way: orders.filter((o) => o.status === 'on_the_way'),
      delivered: orders.filter((o) => o.status === 'delivered'),
    };
  },
  computeMetrics(orders) {
    const today = new Date().toDateString();
    const todayOrders = orders.filter((o) => new Date(o.createdAt).toDateString() === today);
    const revenueToday = todayOrders.reduce((s, o) => s + o.total, 0);
    const itemsSold = todayOrders.reduce((s, o) => s + o.lines.reduce((n, l) => n + l.qty, 0), 0);
    const active = orders.filter((o) => o.status !== 'delivered').length;
    return {
      revenueToday,
      ordersToday: todayOrders.length,
      avgTicket: todayOrders.length ? revenueToday / todayOrders.length : 0,
      itemsSold,
      activeOrders: active,
    };
  },
  formatPrice: (v) => formatCurrency(v, i18n.lang),
  formatCompact: (v) => formatCompact(v, i18n.lang),
  formatTime: (iso) => formatTime(iso, i18n.lang),
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
