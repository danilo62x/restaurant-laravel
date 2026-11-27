<x-layout.marketing :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="{
            category: new URLSearchParams(window.location.search).get('cat') || 'all',
            query: '',
            vegOnly: false,
            maxPrice: 120,
            get names() {
                const m = {};
                for (const it of $store.rt.items) m[it.slug] = $t('menu.items.' + it.slug + '.name');
                return m;
            },
            get filtered() {
                return window.rtHelpers.filterMenu($store.rt.items, { category: this.category, query: this.query, veg: this.vegOnly, maxPrice: this.maxPrice }, this.names);
            },
            changeCategory(c) {
                this.category = c;
                const url = new URL(window.location);
                if (c === 'all') url.searchParams.delete('cat'); else url.searchParams.set('cat', c);
                window.history.replaceState({}, '', url);
            },
            get maxPriceLabel() {
                const cur = { 'pt-BR': 'BRL', en: 'USD', es: 'EUR' }[$store.ui.lang] || 'BRL';
                const loc = { 'pt-BR': 'pt-BR', en: 'en-US', es: 'es-ES' }[$store.ui.lang] || 'pt-BR';
                return new Intl.NumberFormat(loc, { style: 'currency', currency: cur, maximumFractionDigits: 0 }).format(this.maxPrice);
            }
        }">
        <div class="mb-6">
            <h1 class="text-title-sm font-bold text-heading" x-text="$t('menu.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('menu.subtitle')"></p>
        </div>

        {{-- Search + filters --}}
        <div class="mb-5 flex flex-col gap-3 lg:flex-row lg:items-center">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                    <x-icon name="search" :size="18" />
                </span>
                <input type="search" x-model="query" :placeholder="$t('menu.searchPlaceholder')"
                    class="h-11 w-full rounded-full border border-themed bg-gray-50 pl-11 pr-4 text-sm text-body placeholder:text-muted outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
            </div>
            <div class="flex items-center gap-3">
                <button type="button" @click="vegOnly = !vegOnly"
                    class="flex h-11 items-center gap-2 rounded-full border px-4 text-sm font-medium transition"
                    :class="vegOnly ? 'border-success-500 bg-success-50 text-success-700 dark:bg-success-500/15' : 'border-themed text-body'">
                    <x-icon name="leaf" :size="16" /> <span x-text="$t('tags.veg')"></span>
                </button>
                <label class="flex items-center gap-2 text-sm text-muted">
                    <span class="hidden sm:block" x-text="$t('menu.maxPrice')"></span>
                    <input type="range" min="20" max="120" step="10" x-model.number="maxPrice" class="w-28" />
                    <span class="w-16 text-right font-medium text-heading" x-text="maxPriceLabel"></span>
                </label>
            </div>
        </div>

        <x-restaurant.category-tabs value="category" change="changeCategory" />

        <div class="mt-6">
            <template x-if="filtered.length === 0">
                <div class="flex flex-col items-center justify-center px-4 py-12 text-center">
                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800">
                        <x-icon name="search" :size="32" />
                    </span>
                    <p class="mt-5 text-base font-semibold text-heading" x-text="$t('menu.noResults')"></p>
                    <p class="mt-1 max-w-sm text-sm text-muted" x-text="$t('menu.noResultsDesc')"></p>
                </div>
            </template>
            <div x-show="filtered.length > 0" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                <template x-for="item in filtered" :key="item.id">
                    <x-restaurant.menu-item-card item="item" />
                </template>
            </div>
        </div>

        <x-restaurant.item-modal />
    </div>
</x-layout.marketing>
