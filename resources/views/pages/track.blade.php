<x-layout.marketing :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="{ code: @js($code), get order() { return $store.rt.orders.find(o => o.code === this.code) || null; } }">

        {{-- Not found --}}
        <template x-if="!order">
            <div class="mx-auto max-w-3xl px-4 py-20">
                <div class="flex flex-col items-center justify-center px-4 py-12 text-center">
                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800">
                        <x-icon name="search" :size="32" />
                    </span>
                    <p class="mt-5 text-base font-semibold text-heading" x-text="$t('track.notFound')"></p>
                    <p class="mt-1 max-w-sm text-sm text-muted" x-text="$t('track.notFoundDesc')"></p>
                    <a href="{{ route('menu') }}" class="mt-5 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('nav.menu')"></a>
                </div>
            </div>
        </template>

        <template x-if="order">
            <div>
                <div class="surface-card rounded-2xl border p-6 sm:p-8">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-themed pb-5">
                        <div>
                            <p class="text-sm text-muted" x-text="$t('track.orderCode')"></p>
                            <h1 class="text-title-sm font-bold text-heading" x-text="order.code"></h1>
                        </div>
                        <div class="text-right">
                            <p class="flex items-center gap-1.5 text-sm font-medium text-brand-600">
                                <x-icon name="clock" :size="16" /> <span x-text="$t('track.eta', { min: order.etaMinutes })"></span>
                            </p>
                            <p class="mt-0.5 text-xs text-muted" x-text="$time(order.createdAt)"></p>
                        </div>
                    </div>

                    <div class="grid gap-8 pt-6 lg:grid-cols-2">
                        <div>
                            <h2 class="mb-5 text-base font-semibold text-heading" x-text="$t('track.statusTitle')"></h2>
                            <x-restaurant.order-status-timeline status="order.status" type="order.type" />
                        </div>

                        <div>
                            <h2 class="mb-4 text-base font-semibold text-heading" x-text="$t('track.itemsTitle')"></h2>
                            <ul class="space-y-3">
                                <template x-for="(line, i) in order.lines" :key="i">
                                    <li class="flex justify-between gap-3 text-sm">
                                        <div>
                                            <span class="font-medium text-heading" x-text="line.qty + '× ' + $t('menu.items.' + line.nameKey + '.name')"></span>
                                            <span x-show="window.rtHelpers.describeConfig(line.options, line.addOns)" class="block text-xs text-muted" x-text="window.rtHelpers.describeConfig(line.options, line.addOns)"></span>
                                            <span x-show="line.note" class="block text-xs italic text-muted" x-text="'“' + line.note + '”'"></span>
                                        </div>
                                        <span class="font-medium text-heading" x-text="$price(line.unitPrice * line.qty)"></span>
                                    </li>
                                </template>
                            </ul>

                            <dl class="mt-5 space-y-2 border-t border-themed pt-4 text-sm">
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('cart.subtotal')"></dt><dd class="text-heading" x-text="$price(order.subtotal)"></dd></div>
                                <div x-show="order.discount > 0" class="flex justify-between text-success-600"><dt x-text="$t('cart.discount')"></dt><dd x-text="'- ' + $price(order.discount)"></dd></div>
                                <div class="flex justify-between"><dt class="text-muted" x-text="$t('cart.deliveryFee')"></dt><dd class="text-heading" x-text="order.deliveryFee === 0 ? $t('cart.free') : $price(order.deliveryFee)"></dd></div>
                                <div class="flex justify-between border-t border-themed pt-2 text-base"><dt class="font-semibold text-heading" x-text="$t('cart.total')"></dt><dd class="font-bold text-heading" x-text="$price(order.total)"></dd></div>
                            </dl>

                            <div class="mt-5 space-y-1.5 rounded-xl bg-gray-50 p-4 text-sm dark:bg-gray-900/40">
                                <p class="flex items-center gap-2 text-muted">
                                    <span x-show="order.type === 'delivery'"><x-icon name="bike" :size="15" /></span>
                                    <span x-show="order.type === 'pickup'"><x-icon name="shopping-bag" :size="15" /></span>
                                    <span x-text="$t('orderType.' + order.type)"></span>
                                </p>
                                <p x-show="order.address" class="flex items-center gap-2 text-muted"><x-icon name="map-pin" :size="15" /> <span x-text="order.address"></span></p>
                                <p class="flex items-center gap-2 text-muted"><x-icon name="credit-card" :size="15" /> <span x-text="$t('payment.' + order.paymentMethod)"></span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 text-center">
                    <a href="{{ route('menu') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('track.orderMore')"></a>
                </div>
            </div>
        </template>
    </div>
</x-layout.marketing>
