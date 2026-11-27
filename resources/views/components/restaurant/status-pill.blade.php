@props([
    'status' => 'order.status',
    'size' => 'md',
])
{{-- StatusPill — `status` is an Alpine expression resolving to an order status id.
     Mirrors restaurant/react StatusPill (color + icon per status, i18n label). --}}
@php($pad = $size === 'sm' ? 'px-2 py-0.5 text-xs' : 'px-2.5 py-1 text-sm')
@php($iconSize = $size === 'sm' ? 12 : 14)
<span x-data="{ get _st() { return {{ $status }}; }, get meta() { return window.rtHelpers.statusMeta()[this._st] || {}; } }"
    class="inline-flex items-center gap-1.5 rounded-full font-medium {{ $pad }}"
    :style="`background-color: ${meta.color}1a; color: ${meta.color}`">
    @foreach (\App\Support\RtData::statusMeta() as $sid => $meta)
        <span x-show="_st === '{{ $sid }}'" x-cloak><x-icon name="{{ $meta['icon'] }}" :size="$iconSize" :strokeWidth="2.2" /></span>
    @endforeach
    <span x-text="$t('orderStatus.' + _st)"></span>
</span>
