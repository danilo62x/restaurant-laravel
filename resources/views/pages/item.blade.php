<x-layout.marketing :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="{
            slug: @js($slug),
            options: {},
            addOns: [],
            note: '',
            qty: 1,
            get item() { return $store.rt.items.find(i => i.slug === this.slug) || window.rtHelpers.getItem(this.slug) || null; },
            get unitPrice() { return this.item ? window.rtHelpers.computeUnitPrice(this.item, this.options, this.addOns) : 0; },
            get related() { return this.item ? window.rtHelpers.relatedItems(this.item, $store.rt.items, 3) : []; },
            initItem() {
                if (!this.item) return;
                this.options = window.rtHelpers.defaultOptions(this.item);
                this.addOns = [];
                this.note = '';
                this.qty = 1;
            },
            toggleAddOn(id) { this.addOns = this.addOns.includes(id) ? this.addOns.filter(x => x !== id) : [...this.addOns, id]; },
            add() {
                if (!this.item) return;
                $store.cart.addConfigured({ item: this.item, options: this.options, addOns: this.addOns, note: this.note.trim(), qty: this.qty });
                $store.ui.notifySuccess($t('menu.added', { name: $t('menu.items.' + this.item.slug + '.name') }));
                $store.ui.openCartDrawer();
            }
        }" x-init="initItem()">

        {{-- Not found --}}
        <template x-if="!item">
            <div class="mx-auto max-w-3xl px-4 py-20">
                <div class="flex flex-col items-center justify-center px-4 py-12 text-center">
                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800">
                        <x-icon name="search" :size="32" />
                    </span>
                    <p class="mt-5 text-base font-semibold text-heading" x-text="$t('menu.notFound')"></p>
                    <a href="{{ route('menu') }}" class="mt-5 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('nav.menu')"></a>
                </div>
            </div>
        </template>

        <template x-if="item">
            <div>
                {{-- Breadcrumb --}}
                <nav aria-label="Breadcrumb">
                    <ol class="flex flex-wrap items-center gap-1.5 text-sm">
                        <li class="flex items-center gap-1.5">
                            <a href="{{ route('home') }}" class="text-muted transition hover:text-brand-600" x-text="$t('nav.home')"></a>
                            <x-icon name="chevron-right" :size="14" class="text-gray-400" />
                        </li>
                        <li class="flex items-center gap-1.5">
                            <a href="{{ route('menu') }}" class="text-muted transition hover:text-brand-600" x-text="$t('nav.menu')"></a>
                            <x-icon name="chevron-right" :size="14" class="text-gray-400" />
                        </li>
                        <li><span class="font-medium text-heading" x-text="$t('menu.items.' + item.slug + '.name')"></span></li>
                    </ol>
                </nav>

                <div class="mt-6 grid gap-8 lg:grid-cols-2">
                    <div class="relative overflow-hidden rounded-3xl bg-gray-100 dark:bg-gray-800">
                        <img :src="item.image" :alt="$t('menu.items.' + item.slug + '.name')" class="aspect-[4/3] w-full object-cover" />
                        <div class="absolute left-4 top-4 flex gap-1.5">
                            <template x-for="tag in item.tags" :key="tag">
                                <span class="rounded-full bg-white/90 px-2.5 py-1 text-xs font-semibold text-gray-700 dark:bg-gray-dark/90 dark:text-gray-200" x-text="$t('tags.' + tag)"></span>
                            </template>
                        </div>
                    </div>

                    <div>
                        <h1 class="text-title-sm font-bold text-heading" x-text="$t('menu.items.' + item.slug + '.name')"></h1>
                        <div class="mt-2 flex items-center gap-4 text-sm text-muted">
                            <span class="flex items-center gap-1 text-warning-500"><x-icon name="star" :size="15" class="fill-current" /> <span x-text="item.rating.toFixed(1)"></span></span>
                            <span class="flex items-center gap-1"><x-icon name="clock" :size="15" /> <span x-text="item.prepMinutes + ' min'"></span></span>
                        </div>
                        <p class="mt-4 text-sm text-body" x-text="$t('menu.items.' + item.slug + '.desc')"></p>
                        <p class="mt-4 text-2xl font-bold text-heading" x-text="$price(item.price)"></p>

                        {{-- Options --}}
                        <template x-for="group in (item.options || [])" :key="group.id">
                            <div class="mt-6">
                                <div class="mb-2 flex items-center justify-between">
                                    <p class="text-sm font-semibold text-heading" x-text="$t('menu.options.' + group.id)"></p>
                                    <span x-show="group.required" class="rounded-full bg-brand-50 px-2 py-0.5 text-[10px] font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400" x-text="$t('menu.required')"></span>
                                </div>
                                <div class="grid gap-2 sm:grid-cols-3">
                                    <template x-for="c in group.choices" :key="c.id">
                                        <button type="button" @click="options = { ...options, [group.id]: c.id }"
                                            class="rounded-lg border px-3 py-2 text-sm transition"
                                            :class="options[group.id] === c.id ? 'border-brand-500 bg-brand-50/50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-300' : 'border-themed text-body'">
                                            <span x-text="$t('menu.choices.' + c.id)"></span>
                                            <span x-show="c.priceDelta > 0" class="block text-xs text-muted" x-text="'+ ' + $price(c.priceDelta)"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </template>

                        {{-- Add-ons --}}
                        <template x-if="(item.addOns || []).length > 0">
                            <div class="mt-6">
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

                        {{-- Note --}}
                        <div class="mt-6">
                            <label class="mb-1.5 block text-sm font-semibold text-heading" x-text="$t('menu.note')"></label>
                            <textarea rows="2" x-model="note" :placeholder="$t('menu.notePlaceholder')"
                                class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body placeholder:text-muted"></textarea>
                        </div>

                        {{-- Add to cart --}}
                        <div class="mt-6 flex items-center gap-3">
                            <x-ui.quantity-stepper value="qty" :min="1" :max="20" />
                            <button type="button" @click="add()" :disabled="!item.available"
                                class="flex h-12 flex-1 items-center justify-center gap-2 rounded-xl bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600 disabled:opacity-50">
                                <x-icon name="cart" :size="18" />
                                <span x-text="item.available ? $t('menu.addForPrice', { price: $price(unitPrice * qty) }) : $t('menu.unavailable')"></span>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Related --}}
                <template x-if="related.length > 0">
                    <section class="mt-14">
                        <h2 class="mb-5 text-lg font-bold text-heading" x-text="$t('menu.related')"></h2>
                        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                            <template x-for="r in related" :key="r.id">
                                <x-restaurant.menu-item-card item="r" />
                            </template>
                        </div>
                    </section>
                </template>
            </div>
        </template>

        <x-restaurant.item-modal />
    </div>
</x-layout.marketing>
