{{-- CartDrawer — slide-over mini-cart bound to the rt-cart store.
     Mirrors restaurant/react CartDrawer. --}}
<div x-data class="fixed inset-0 z-[60]" :class="$store.ui.cartDrawerOpen ? '' : 'pointer-events-none'" :aria-hidden="!$store.ui.cartDrawerOpen">
    <div class="absolute inset-0 bg-gray-900/40 transition-opacity"
        :class="$store.ui.cartDrawerOpen ? 'opacity-100' : 'opacity-0'"
        @click="$store.ui.closeCartDrawer()"></div>

    <aside class="surface-card absolute right-0 top-0 flex h-full w-full max-w-md flex-col border-l shadow-theme-xl transition-transform duration-300"
        :class="$store.ui.cartDrawerOpen ? 'translate-x-0' : 'translate-x-full'"
        role="dialog" :aria-label="$t('cart.drawerTitle')"
        @keydown.escape.window="$store.ui.closeCartDrawer()">
        <div class="flex items-center justify-between border-b border-themed px-5 py-4">
            <h2 class="flex items-center gap-2 text-lg font-semibold text-heading">
                <x-icon name="cart" :size="20" /> <span x-text="$t('cart.drawerTitle')"></span>
            </h2>
            <button type="button" @click="$store.ui.closeCartDrawer()" :aria-label="$t('common.close')"
                class="flex h-9 w-9 items-center justify-center rounded-full text-muted hover:text-heading">
                <x-icon name="x" :size="20" />
            </button>
        </div>

        {{-- Empty --}}
        <div x-show="$store.cart.items.length === 0" class="flex flex-1 flex-col items-center justify-center px-4 py-12 text-center">
            <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800">
                <x-icon name="cart" :size="32" />
            </span>
            <p class="mt-5 text-base font-semibold text-heading" x-text="$t('cart.empty')"></p>
            <p class="mt-1 max-w-sm text-sm text-muted" x-text="$t('cart.emptyDesc')"></p>
            <a href="{{ route('menu') }}" @click="$store.ui.closeCartDrawer()"
                class="mt-5 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600"
                x-text="$t('cart.browseMenu')"></a>
        </div>

        {{-- Items --}}
        <template x-if="$store.cart.items.length > 0">
            <div class="flex flex-1 flex-col overflow-hidden">
                <div class="flex-1 space-y-4 overflow-y-auto px-5 py-4">
                    <template x-for="item in $store.cart.items" :key="item.id">
                        <div class="flex gap-3">
                            <a :href="`/item/${item.slug}`" @click="$store.ui.closeCartDrawer()" class="shrink-0">
                                <img :src="item.image" :alt="$t('menu.items.' + item.nameKey + '.name')"
                                    class="h-20 w-20 rounded-xl border border-themed object-cover" />
                            </a>
                            <div class="flex flex-1 flex-col">
                                <div class="flex justify-between gap-2">
                                    <a :href="`/item/${item.slug}`" @click="$store.ui.closeCartDrawer()"
                                        class="line-clamp-1 text-sm font-medium text-heading hover:text-brand-600"
                                        x-text="$t('menu.items.' + item.nameKey + '.name')"></a>
                                    <button type="button" @click="$store.cart.removeItem(item.id)" :aria-label="$t('common.delete')"
                                        class="text-gray-400 hover:text-error-500">
                                        <x-icon name="trash" :size="16" />
                                    </button>
                                </div>
                                <p x-show="window.rtHelpers.describeConfig(item.options, item.addOns)" class="mt-0.5 line-clamp-1 text-xs text-muted"
                                    x-text="window.rtHelpers.describeConfig(item.options, item.addOns)"></p>
                                <p x-show="item.note" class="text-xs italic text-muted" x-text="'“' + item.note + '”'"></p>
                                <div class="mt-auto flex items-center justify-between pt-2">
                                    <x-ui.quantity-stepper value="item.qty" onChange="(q) => $store.cart.setQty(item.id, q)" :min="1" :max="20" size="sm" />
                                    <span class="text-sm font-semibold text-heading" x-text="$price(item.unitPrice * item.qty)"></span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="border-t border-themed px-5 py-4">
                    <div class="mb-4 flex items-center justify-between">
                        <span class="text-sm text-muted" x-text="$t('cart.subtotal')"></span>
                        <span class="text-lg font-bold text-heading" x-text="$price($store.cart.subtotal)"></span>
                    </div>
                    <div class="flex flex-col gap-2">
                        <a href="{{ route('cart') }}" @click="$store.ui.closeCartDrawer()"
                            class="flex h-11 items-center justify-center rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600"
                            x-text="$t('cart.viewCart')"></a>
                        <a href="{{ route('checkout') }}" @click="$store.ui.closeCartDrawer()"
                            class="flex h-11 items-center justify-center rounded-lg border border-themed text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                            x-text="$t('cart.checkout')"></a>
                    </div>
                </div>
            </div>
        </template>
    </aside>
</div>
