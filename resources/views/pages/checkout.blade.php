<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($payments = [['id' => 'pix', 'icon' => 'zap'], ['id' => 'card', 'icon' => 'credit-card'], ['id' => 'cash', 'icon' => 'dollar']])
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="{
            name: '', phone: '', address: '', payment: 'pix',
            errors: {},
            validate() {
                this.errors = {};
                if (!this.name.trim()) this.errors.name = $t('checkout.errors.name');
                if (!this.phone.trim()) this.errors.phone = $t('checkout.errors.phone');
                if ($store.cart.orderType === 'delivery' && !this.address.trim()) this.errors.address = $t('checkout.errors.address');
                return Object.keys(this.errors).length === 0;
            },
            submit() {
                if (!this.validate()) return;
                const order = $store.rt.placeOrder({
                    customer: this.name, phone: this.phone,
                    address: $store.cart.orderType === 'delivery' ? this.address : undefined,
                    type: $store.cart.orderType, lines: $store.cart.items,
                    subtotal: $store.cart.subtotal, deliveryFee: $store.cart.deliveryFee,
                    discount: $store.cart.discount, total: $store.cart.total, paymentMethod: this.payment,
                });
                $store.cart.clear();
                $store.ui.notifySuccess($t('checkout.placed'));
                window.location.href = '/pedido/' + order.code;
            }
        }">
        {{-- Empty --}}
        <template x-if="$store.cart.items.length === 0">
            <div class="mx-auto max-w-3xl px-4 py-20">
                <div class="flex flex-col items-center justify-center px-4 py-12 text-center">
                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800">
                        <x-icon name="cart" :size="32" />
                    </span>
                    <p class="mt-5 text-base font-semibold text-heading" x-text="$t('cart.empty')"></p>
                    <p class="mt-1 max-w-sm text-sm text-muted" x-text="$t('cart.emptyDesc')"></p>
                    <a href="{{ route('menu') }}" class="mt-5 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('cart.browseMenu')"></a>
                </div>
            </div>
        </template>

        <template x-if="$store.cart.items.length > 0">
            <div>
                <h1 class="mb-6 text-title-sm font-bold text-heading" x-text="$t('checkout.title')"></h1>

                <form @submit.prevent="submit()" class="grid gap-6 lg:grid-cols-[1fr_360px]">
                    <div class="space-y-6">
                        {{-- Customer --}}
                        <section class="surface-card rounded-2xl border p-6">
                            <h2 class="mb-4 flex items-center gap-2 text-lg font-semibold text-heading">
                                <x-icon name="user" :size="20" /> <span x-text="$t('checkout.contactInfo')"></span>
                            </h2>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('checkout.name')"></label>
                                    <input x-model="name" :placeholder="$t('checkout.namePlaceholder')"
                                        class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body placeholder:text-muted" />
                                    <p x-show="errors.name" class="mt-1 text-xs text-error-500" x-text="errors.name"></p>
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('checkout.phone')"></label>
                                    <input x-model="phone" placeholder="(11) 90000-0000"
                                        class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body placeholder:text-muted" />
                                    <p x-show="errors.phone" class="mt-1 text-xs text-error-500" x-text="errors.phone"></p>
                                </div>
                            </div>
                            <div x-show="$store.cart.orderType === 'delivery'" class="mt-4">
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('checkout.address')"></label>
                                <input x-model="address" :placeholder="$t('checkout.addressPlaceholder')"
                                    class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body placeholder:text-muted" />
                                <p x-show="errors.address" class="mt-1 text-xs text-error-500" x-text="errors.address"></p>
                            </div>
                            <p class="mt-3 flex items-center gap-2 text-xs text-muted">
                                <span x-show="$store.cart.orderType === 'delivery'"><x-icon name="bike" :size="14" /></span>
                                <span x-show="$store.cart.orderType === 'pickup'"><x-icon name="shopping-bag" :size="14" /></span>
                                <span x-text="$store.cart.orderType === 'delivery' ? $t('checkout.deliveryNote') : $t('checkout.pickupNote')"></span>
                            </p>
                        </section>

                        {{-- Payment --}}
                        <section class="surface-card rounded-2xl border p-6">
                            <h2 class="mb-4 flex items-center gap-2 text-lg font-semibold text-heading">
                                <x-icon name="credit-card" :size="20" /> <span x-text="$t('checkout.payment')"></span>
                            </h2>
                            <div class="grid gap-3 sm:grid-cols-3">
                                @foreach ($payments as $p)
                                    <button type="button" @click="payment = '{{ $p['id'] }}'"
                                        class="flex items-center gap-3 rounded-xl border px-4 py-3 text-sm font-medium transition"
                                        :class="payment === '{{ $p['id'] }}' ? 'border-brand-500 bg-brand-50/50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-300' : 'border-themed text-body'">
                                        <x-icon name="{{ $p['icon'] }}" :size="18" /> <span x-text="$t('payment.{{ $p['id'] }}')"></span>
                                    </button>
                                @endforeach
                            </div>
                            <p class="mt-3 text-xs text-muted" x-text="$t('checkout.paymentMock')"></p>
                        </section>
                    </div>

                    {{-- Review --}}
                    <aside class="surface-card h-fit rounded-2xl border p-6">
                        <h2 class="text-lg font-semibold text-heading" x-text="$t('checkout.review')"></h2>
                        <ul class="mt-4 space-y-2 text-sm">
                            <template x-for="it in $store.cart.items" :key="it.id">
                                <li class="flex justify-between gap-2">
                                    <span class="text-body" x-text="it.qty + '× ' + $t('menu.items.' + it.nameKey + '.name')"></span>
                                    <span class="font-medium text-heading" x-text="$price(it.unitPrice * it.qty)"></span>
                                </li>
                            </template>
                        </ul>
                        <dl class="mt-4 space-y-2 border-t border-themed pt-4 text-sm">
                            <div class="flex justify-between"><dt class="text-muted" x-text="$t('cart.subtotal')"></dt><dd class="text-heading" x-text="$price($store.cart.subtotal)"></dd></div>
                            <div x-show="$store.cart.discount > 0" class="flex justify-between text-success-600"><dt x-text="$t('cart.discount')"></dt><dd x-text="'- ' + $price($store.cart.discount)"></dd></div>
                            <div class="flex justify-between"><dt class="text-muted" x-text="$t('cart.deliveryFee')"></dt><dd class="text-heading" x-text="$store.cart.deliveryFee === 0 ? $t('cart.free') : $price($store.cart.deliveryFee)"></dd></div>
                        </dl>
                        <div class="mt-4 flex items-center justify-between border-t border-themed pt-4">
                            <span class="font-semibold text-heading" x-text="$t('cart.total')"></span>
                            <span class="text-xl font-bold text-heading" x-text="$price($store.cart.total)"></span>
                        </div>
                        <button type="submit" class="mt-5 flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-brand-500 text-sm font-semibold text-white transition hover:bg-brand-600">
                            <x-icon name="check-circle" :size="18" /> <span x-text="$t('checkout.confirm')"></span>
                        </button>
                    </aside>
                </form>
            </div>
        </template>
    </div>
</x-layout.marketing>
