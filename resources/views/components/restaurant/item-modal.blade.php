{{-- ItemModal — singleton; listens for `rt:configure` (item slug) and lets the
     user pick options / add-ons / note / qty before adding to the cart.
     Mirrors restaurant/react ItemModal + ModalBase. --}}
<div x-data="{
        open: false,
        item: null,
        options: {},
        addOns: [],
        note: '',
        qty: 1,
        get unitPrice() { return this.item ? window.rtHelpers.computeUnitPrice(this.item, this.options, this.addOns) : 0; },
        toggleAddOn(id) {
            this.addOns = this.addOns.includes(id) ? this.addOns.filter(x => x !== id) : [...this.addOns, id];
        },
        openFor(slug) {
            const it = window.rtHelpers.getItem(slug);
            if (!it) return;
            this.item = it;
            this.options = window.rtHelpers.defaultOptions(it);
            this.addOns = [];
            this.note = '';
            this.qty = 1;
            this.open = true;
        },
        add() {
            if (!this.item) return;
            $store.cart.addConfigured({ item: this.item, options: this.options, addOns: this.addOns, note: this.note.trim(), qty: this.qty });
            $store.ui.notifySuccess($t('menu.added', { name: $t('menu.items.' + this.item.slug + '.name') }));
            this.open = false;
            $store.ui.openCartDrawer();
        }
    }"
    @rt:configure.window="openFor($event.detail)"
    @keydown.escape.window="open = false">
    <div x-show="open" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-gray-900/50" @click="open = false"></div>
        <div x-show="open" x-transition
            class="surface-card relative z-10 max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border p-6 shadow-theme-xl" role="dialog">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-heading" x-text="item ? $t('menu.items.' + item.slug + '.name') : ''"></h2>
                <button type="button" @click="open = false" class="flex h-9 w-9 items-center justify-center rounded-full text-muted hover:text-heading">
                    <x-icon name="x" :size="20" />
                </button>
            </div>

            <template x-if="item">
                <div>
                    <div class="grid gap-5 sm:grid-cols-[180px_1fr]">
                        <img :src="item.image" :alt="$t('menu.items.' + item.slug + '.name')"
                            class="h-40 w-full rounded-xl border border-themed object-cover sm:h-44" />
                        <div>
                            <p class="text-sm text-muted" x-text="$t('menu.items.' + item.slug + '.desc')"></p>

                            <template x-for="group in (item.options || [])" :key="group.id">
                                <div class="mt-4">
                                    <div class="mb-2 flex items-center justify-between">
                                        <p class="text-sm font-semibold text-heading" x-text="$t('menu.options.' + group.id)"></p>
                                        <span x-show="group.required" class="rounded-full bg-brand-50 px-2 py-0.5 text-[10px] font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400" x-text="$t('menu.required')"></span>
                                    </div>
                                    <div class="space-y-2">
                                        <template x-for="c in group.choices" :key="c.id">
                                            <label class="flex cursor-pointer items-center justify-between rounded-lg border px-3 py-2 text-sm transition"
                                                :class="options[group.id] === c.id ? 'border-brand-500 bg-brand-50/50 dark:bg-brand-500/10' : 'border-themed'">
                                                <span class="flex items-center gap-2 text-body">
                                                    <input type="radio" :name="group.id" :checked="options[group.id] === c.id"
                                                        @change="options = { ...options, [group.id]: c.id }" class="h-4 w-4 accent-brand-500" />
                                                    <span x-text="$t('menu.choices.' + c.id)"></span>
                                                </span>
                                                <span x-show="c.priceDelta > 0" class="text-xs font-medium text-muted" x-text="'+ ' + $price(c.priceDelta)"></span>
                                            </label>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            <template x-if="(item.addOns || []).length > 0">
                                <div class="mt-4">
                                    <p class="mb-2 text-sm font-semibold text-heading" x-text="$t('menu.addOnsTitle')"></p>
                                    <div class="space-y-2">
                                        <template x-for="a in item.addOns" :key="a.id">
                                            <label class="flex cursor-pointer items-center justify-between rounded-lg border px-3 py-2 text-sm transition"
                                                :class="addOns.includes(a.id) ? 'border-brand-500 bg-brand-50/50 dark:bg-brand-500/10' : 'border-themed'">
                                                <span class="flex items-center gap-2 text-body">
                                                    <input type="checkbox" :checked="addOns.includes(a.id)" @change="toggleAddOn(a.id)" class="h-4 w-4 rounded accent-brand-500" />
                                                    <span x-text="$t('menu.addons.' + a.id)"></span>
                                                </span>
                                                <span class="text-xs font-medium text-muted" x-text="'+ ' + $price(a.price)"></span>
                                            </label>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            <div class="mt-4">
                                <label class="mb-1.5 block text-sm font-semibold text-heading" x-text="$t('menu.note')"></label>
                                <textarea rows="2" x-model="note" :placeholder="$t('menu.notePlaceholder')"
                                    class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body placeholder:text-muted"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 flex items-center justify-between gap-3 border-t border-themed pt-4">
                        <x-ui.quantity-stepper value="qty" :min="1" :max="20" />
                        <button type="button" @click="add()"
                            class="flex h-11 flex-1 items-center justify-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600 sm:flex-none">
                            <x-icon name="cart" :size="16" />
                            <span x-text="$t('menu.addForPrice', { price: $price(unitPrice * qty) })"></span>
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
