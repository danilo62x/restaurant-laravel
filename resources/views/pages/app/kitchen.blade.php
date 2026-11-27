<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($columns = \App\Support\RtData::ORDER_FLOW)
    @php($statusMeta = \App\Support\RtData::statusMeta())
    <div x-data="{
            typeFilter: 'all',
            get filtered() { return this.typeFilter === 'all' ? $store.rt.orders : $store.rt.orders.filter(o => o.type === this.typeFilter); },
            get grouped() { return window.rtHelpers.ordersByStatus(this.filtered); }
        }">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-heading" x-text="$t('kds.title')"></h1>
                <p class="mt-1 text-sm text-muted" x-text="$t('kds.subtitle')"></p>
            </div>
            <div class="flex gap-1 rounded-lg border border-themed p-1">
                @foreach (['all', 'delivery', 'pickup'] as $f)
                    <button type="button" @click="typeFilter = '{{ $f }}'"
                        class="rounded-md px-3 py-1.5 text-sm font-medium transition"
                        :class="typeFilter === '{{ $f }}' ? 'bg-brand-500 text-white' : 'text-body hover:bg-gray-50 dark:hover:bg-gray-800'"
                        x-text="'{{ $f }}' === 'all' ? $t('kds.allTypes') : $t('orderType.{{ $f }}')"></button>
                @endforeach
            </div>
        </div>

        <div class="flex gap-4 overflow-x-auto pb-4">
            @foreach ($columns as $status)
                @php($meta = $statusMeta[$status])
                <div class="flex w-80 shrink-0 flex-col rounded-2xl border border-themed surface-card p-3"
                    x-data="{ get list() { return grouped['{{ $status }}'] || []; } }">
                    <div class="mb-3 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg" style="background-color: {{ $meta['color'] }}1a; color: {{ $meta['color'] }}">
                                <x-icon name="{{ $meta['icon'] }}" :size="15" />
                            </span>
                            <span class="text-sm font-semibold text-heading" x-text="$t('orderStatus.{{ $status }}')"></span>
                        </div>
                        <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-muted dark:bg-gray-800" x-text="list.length"></span>
                    </div>

                    <div class="flex flex-1 flex-col gap-3 overflow-y-auto no-scrollbar" style="min-height: 80px">
                        <template x-for="order in list" :key="order.code">
                            <x-restaurant.order-card order="order" />
                        </template>
                        <div x-show="list.length === 0" class="flex flex-1 items-center justify-center rounded-xl border border-dashed border-themed py-8 text-xs text-muted" x-text="$t('kds.emptyColumn')"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layout.app>
