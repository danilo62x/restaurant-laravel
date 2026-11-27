@props([
    'order' => 'order',
])
{{-- OrderCard (KDS) — `order` is an Alpine expression. Advances status via the
     rt store. Mirrors restaurant/react OrderCard. --}}
<div x-data="{
        get o() { return {{ $order }}; },
        get next() { return window.rtHelpers.nextStatus(this.o.status, this.o.type); },
        advance() {
            $store.rt.advanceOrderStatus(this.o.code);
            $store.ui.notifySuccess($t('kds.advanced', { code: this.o.code }));
        }
    }"
    class="surface-card rounded-xl border p-4 shadow-theme-xs">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
            <span class="text-sm font-bold text-heading" x-text="o.code"></span>
            <span class="flex items-center gap-1 text-xs text-muted">
                <span x-show="o.type === 'delivery'"><x-icon name="bike" :size="13" /></span>
                <span x-show="o.type === 'pickup'"><x-icon name="shopping-bag" :size="13" /></span>
                <span x-text="$t('orderType.' + o.type)"></span>
            </span>
        </div>
        <span class="text-xs text-muted" x-text="$time(o.createdAt)"></span>
    </div>

    <p class="mt-1 text-xs text-muted" x-text="o.customer"></p>

    <ul class="mt-3 space-y-1.5">
        <template x-for="(line, i) in o.lines" :key="i">
            <li class="text-sm text-body">
                <span class="font-medium text-heading" x-text="line.qty + '×'"></span>
                <span x-text="$t('menu.items.' + line.nameKey + '.name')"></span>
                <span x-show="window.rtHelpers.describeConfig(line.options, line.addOns)" class="block pl-5 text-xs text-muted"
                    x-text="window.rtHelpers.describeConfig(line.options, line.addOns)"></span>
                <span x-show="line.note" class="block pl-5 text-xs italic text-muted" x-text="'“' + line.note + '”'"></span>
            </li>
        </template>
    </ul>

    <div class="mt-3 flex items-center justify-between border-t border-themed pt-3">
        <x-restaurant.status-pill status="o.status" size="sm" />
        <span class="text-sm font-bold text-heading" x-text="$price(o.total)"></span>
    </div>

    <button type="button" x-show="next" @click="advance()"
        class="mt-3 flex h-9 w-full items-center justify-center gap-1.5 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600">
        <span x-text="$t('kds.advanceTo', { status: $t('orderStatus.' + next) })"></span>
        <x-icon name="arrow-right" :size="15" />
    </button>
</div>
