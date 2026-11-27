@props([
    'value' => 'qty',
    'onChange' => null,
    'min' => 1,
    'max' => 20,
    'size' => 'md',
])
{{-- Quantity stepper — `value` / `onChange` are Alpine expressions.
     If onChange is null, mutate `value` directly (lvalue expression). --}}
@php($dec = $onChange ? $onChange.'(Math.max('.$min.', ('.$value.') - 1))' : $value.' = Math.max('.$min.', ('.$value.') - 1)')
@php($inc = $onChange ? $onChange.'(Math.min('.$max.', ('.$value.') + 1))' : $value.' = Math.min('.$max.', ('.$value.') + 1)')
@php($btn = $size === 'sm' ? 'h-7 w-7' : 'h-9 w-9')
@php($txt = $size === 'sm' ? 'w-7 text-sm' : 'w-9 text-sm')
<div class="inline-flex items-center rounded-lg border border-themed">
    <button type="button" @click="{{ $dec }}" :disabled="({{ $value }}) <= {{ $min }}"
        class="flex {{ $btn }} items-center justify-center text-muted transition hover:text-heading disabled:opacity-40">
        <x-icon name="minus" :size="$size === 'sm' ? 13 : 15" />
    </button>
    <span class="text-center font-medium text-heading {{ $txt }}" x-text="{{ $value }}"></span>
    <button type="button" @click="{{ $inc }}" :disabled="({{ $value }}) >= {{ $max }}"
        class="flex {{ $btn }} items-center justify-center text-muted transition hover:text-heading disabled:opacity-40">
        <x-icon name="plus" :size="$size === 'sm' ? 13 : 15" />
    </button>
</div>
