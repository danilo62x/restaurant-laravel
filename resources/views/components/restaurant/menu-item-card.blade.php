@props([
    'item' => 'item',
])
{{-- MenuItemCard — `item` is an Alpine expression resolving to a menu item object.
     Mirrors restaurant/react MenuItemCard. Items needing config dispatch
     `rt:configure` (caught by the page-level ItemModal); others add directly. --}}
@php($tagStyles = ['veg' => 'bg-success-500', 'picante' => 'bg-error-500', 'novo' => 'bg-brand-500'])
@php($tagIcons = ['veg' => 'leaf', 'picante' => 'flame', 'novo' => 'sparkles'])
<div x-data="{
        get it() { return {{ $item }}; },
        get needsConfig() { return (this.it.options || []).length > 0 || (this.it.addOns || []).length > 0; },
        add() {
            if (!this.it.available) return;
            if (this.needsConfig) { $dispatch('rt:configure', this.it.slug); return; }
            $store.cart.addConfigured({ item: this.it, options: {}, addOns: [], note: '', qty: 1 });
            $store.ui.notifySuccess($t('menu.added', { name: $t('menu.items.' + this.it.slug + '.name') }));
            $store.ui.openCartDrawer();
        }
    }"
    class="surface-card group flex flex-col overflow-hidden rounded-2xl border transition hover:shadow-theme-md">
    <a :href="`/item/${it.slug}`" class="relative block aspect-[4/3] overflow-hidden bg-gray-100 dark:bg-gray-800">
        <img :src="it.image" :alt="$t('menu.items.' + it.slug + '.name')" loading="lazy"
            class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
        <div class="absolute left-3 top-3 flex flex-col gap-1.5">
            <template x-for="tag in it.tags" :key="tag">
                <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-semibold text-white"
                    :class="{ @foreach ($tagStyles as $tag => $cls) '{{ $cls }}': tag === '{{ $tag }}', @endforeach }">
                    @foreach ($tagIcons as $tag => $icon)
                        <span x-show="tag === '{{ $tag }}'"><x-icon name="{{ $icon }}" :size="11" :strokeWidth="2.4" /></span>
                    @endforeach
                    <span x-text="$t('tags.' + tag)"></span>
                </span>
            </template>
        </div>
        <div x-show="!it.available" x-cloak class="absolute inset-0 flex items-center justify-center bg-white/60 dark:bg-gray-900/60">
            <span class="rounded-full bg-gray-900/80 px-3 py-1 text-xs font-semibold text-white" x-text="$t('menu.unavailable')"></span>
        </div>
    </a>

    <div class="flex flex-1 flex-col p-4">
        <div class="flex items-start justify-between gap-2">
            <a :href="`/item/${it.slug}`" class="text-sm font-semibold text-heading hover:text-brand-600" x-text="$t('menu.items.' + it.slug + '.name')"></a>
            <span class="flex items-center gap-1 text-xs font-medium text-warning-500">
                <x-icon name="star" :size="13" class="fill-current" /> <span x-text="it.rating.toFixed(1)"></span>
            </span>
        </div>
        <p class="mt-1 line-clamp-2 text-xs text-muted" x-text="$t('menu.items.' + it.slug + '.desc')"></p>

        <div class="mt-auto flex items-center justify-between pt-4">
            <div>
                <span x-show="needsConfig" class="block text-[11px] text-muted" x-text="$t('menu.from')"></span>
                <span class="text-base font-bold text-heading" x-text="$price(it.price)"></span>
            </div>
            <button type="button" @click="add()" :disabled="!it.available"
                class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-50">
                <span x-show="needsConfig"><x-icon name="plus" :size="16" /></span>
                <span x-show="!needsConfig"><x-icon name="cart" :size="16" /></span>
                <span x-text="needsConfig ? $t('menu.choose') : $t('menu.add')"></span>
            </button>
        </div>
    </div>
</div>
