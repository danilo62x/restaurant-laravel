@props([
    'value' => 'category',
    'change' => null,
    'showAll' => true,
])
{{-- CategoryTabs — `value` is an Alpine expression (current category id or 'all').
     `change` is a function name receiving the new id; defaults to assigning `value`. --}}
@php($onPick = $change ?: null)
<div class="flex gap-2 overflow-x-auto pb-1 no-scrollbar" role="tablist">
    @if ($showAll)
        @php($pick = $onPick ? $onPick."('all')" : $value." = 'all'")
        <button type="button" role="tab" @click="{{ $pick }}" :aria-selected="({{ $value }}) === 'all'"
            class="flex shrink-0 items-center gap-2 rounded-full border px-4 py-2 text-sm font-medium transition"
            :class="({{ $value }}) === 'all' ? 'border-brand-500 bg-brand-500 text-white' : 'border-themed text-body hover:border-brand-300 hover:text-brand-600'">
            <x-icon name="list" :size="16" />
            <span x-text="$t('menu.allCategories')"></span>
        </button>
    @endif
    @foreach (\App\Support\RtData::categories() as $cat)
        @php($pick = $onPick ? $onPick."('".$cat['id']."')" : $value." = '".$cat['id']."'")
        <button type="button" role="tab" @click="{{ $pick }}" :aria-selected="({{ $value }}) === '{{ $cat['id'] }}'"
            class="flex shrink-0 items-center gap-2 rounded-full border px-4 py-2 text-sm font-medium transition"
            :class="({{ $value }}) === '{{ $cat['id'] }}' ? 'border-brand-500 bg-brand-500 text-white' : 'border-themed text-body hover:border-brand-300 hover:text-brand-600'">
            <x-icon name="{{ $cat['icon'] }}" :size="16" />
            <span x-text="$t('categories.{{ $cat['id'] }}')"></span>
        </button>
    @endforeach
</div>
