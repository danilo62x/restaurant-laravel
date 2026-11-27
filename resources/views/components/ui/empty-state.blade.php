@props([
    'icon' => 'search',
    'title' => '',
    'description' => null,
])
<div class="flex flex-col items-center justify-center px-4 py-12 text-center">
    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800">
        <x-icon name="{{ $icon }}" :size="32" />
    </span>
    <p class="mt-5 text-base font-semibold text-heading">{{ $title }}</p>
    @if ($description)
        <p class="mt-1 max-w-sm text-sm text-muted">{{ $description }}</p>
    @endif
    @isset($action)
        <div class="mt-5">{{ $action }}</div>
    @endisset
</div>
