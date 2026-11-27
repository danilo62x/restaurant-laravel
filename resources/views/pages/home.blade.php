<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($categories = \App\Support\RtData::categories())
    @php($infoBlocks = [
        ['icon' => 'clock', 'title' => 'home.info.hoursTitle', 'lines' => ['home.info.hoursWeek', 'home.info.hoursWeekend']],
        ['icon' => 'map-pin', 'title' => 'home.info.addressTitle', 'lines' => ['home.info.address', 'home.info.addressCity']],
        ['icon' => 'phone', 'title' => 'home.info.contactTitle', 'lines' => ['home.info.phone', 'home.info.email']],
    ])

    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-brand-50 via-white to-brand-100 dark:from-gray-900 dark:via-gray-dark dark:to-gray-900"></div>
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-24">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-brand-500/10 px-3 py-1 text-xs font-medium text-brand-600 dark:text-brand-400">
                    <x-icon name="bike" :size="14" /> <span x-text="$t('home.hero.badge')"></span>
                </span>
                <h1 class="mt-5 text-title-md font-bold leading-tight text-heading sm:text-title-lg" x-text="$t('home.hero.title')"></h1>
                <p class="mt-4 max-w-lg text-base text-muted" x-text="$t('home.hero.subtitle')"></p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('menu') }}" class="flex h-12 items-center gap-2 rounded-xl bg-brand-500 px-6 text-sm font-semibold text-white shadow-theme-md transition hover:bg-brand-600">
                        <x-icon name="utensils" :size="18" /> <span x-text="$t('home.hero.ctaPrimary')"></span>
                    </a>
                    <a href="{{ route('menu') }}" class="flex h-12 items-center gap-2 rounded-xl border border-themed px-6 text-sm font-semibold text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                        <x-icon name="cart" :size="18" /> <span x-text="$t('home.hero.ctaSecondary')"></span>
                    </a>
                </div>
                <div class="mt-8 flex flex-wrap gap-6 text-sm text-muted">
                    <span class="flex items-center gap-2"><x-icon name="clock" :size="16" class="text-brand-500" /> <span x-text="$t('home.hero.fastDelivery')"></span></span>
                    <span class="flex items-center gap-2"><x-icon name="star" :size="16" class="text-warning-500" /> <span x-text="$t('home.hero.rated')"></span></span>
                </div>
            </div>
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=720&h=560&fit=crop&q=70&auto=format" :alt="$t('brand')" class="aspect-[5/4] w-full rounded-3xl object-cover shadow-theme-xl" />
                <div class="surface-card absolute -bottom-5 -left-5 hidden items-center gap-3 rounded-2xl border p-4 shadow-theme-lg sm:flex">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-success-50 text-success-600 dark:bg-success-500/15">
                        <x-icon name="check-circle" :size="22" />
                    </span>
                    <div>
                        <p class="text-sm font-bold text-heading">+12k</p>
                        <p class="text-xs text-muted" x-text="$t('home.hero.ordersDelivered')"></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Categories --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="mb-8 text-center">
            <h2 class="text-title-sm font-bold text-heading" x-text="$t('home.categories.title')"></h2>
            <p class="mt-2 text-sm text-muted" x-text="$t('home.categories.subtitle')"></p>
        </div>
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            @foreach ($categories as $c)
                <a href="{{ route('menu', ['cat' => $c['id']]) }}"
                    class="surface-card group flex flex-col items-center gap-3 rounded-2xl border p-5 text-center transition hover:shadow-theme-md">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 transition group-hover:bg-brand-500 group-hover:text-white dark:bg-brand-500/15">
                        <x-icon name="{{ $c['icon'] }}" :size="26" />
                    </span>
                    <span class="text-sm font-medium text-heading" x-text="$t('categories.{{ $c['id'] }}')"></span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Popular items --}}
    <section class="border-y border-themed surface-card">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8" x-data="{ get popular() { return window.rtHelpers.popularItems($store.rt.items, 6); } }">
            <div class="mb-8 flex items-end justify-between">
                <div>
                    <h2 class="text-title-sm font-bold text-heading" x-text="$t('home.popular.title')"></h2>
                    <p class="mt-2 text-sm text-muted" x-text="$t('home.popular.subtitle')"></p>
                </div>
                <a href="{{ route('menu') }}" class="hidden text-sm font-medium text-brand-600 hover:text-brand-700 sm:block" x-text="$t('common.viewAll')"></a>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="item in popular" :key="item.id">
                    <x-restaurant.menu-item-card item="item" />
                </template>
            </div>
        </div>
    </section>

    {{-- Hours & address --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-6 lg:grid-cols-3">
            @foreach ($infoBlocks as $block)
                <div class="surface-card flex gap-4 rounded-2xl border p-6">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                        <x-icon name="{{ $block['icon'] }}" :size="24" />
                    </span>
                    <div>
                        <h3 class="text-sm font-semibold text-heading" x-text="$t('{{ $block['title'] }}')"></h3>
                        @foreach ($block['lines'] as $line)
                            <p class="mt-1 text-sm text-muted" x-text="$t('{{ $line }}')"></p>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="border-t border-themed surface-card">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="mb-8 text-center">
                <h2 class="text-title-sm font-bold text-heading" x-text="$t('home.testimonials.title')"></h2>
            </div>
            <div class="grid gap-5 lg:grid-cols-3">
                @foreach (['t1', 't2', 't3'] as $id)
                    <figure class="rounded-2xl border border-themed p-6">
                        <div class="flex gap-0.5 text-warning-500">
                            @for ($i = 0; $i < 5; $i++)<x-icon name="star" :size="16" class="fill-current" />@endfor
                        </div>
                        <blockquote class="mt-3 text-sm text-body" x-text="'“' + $t('home.testimonials.{{ $id }}.text') + '”'"></blockquote>
                        <figcaption class="mt-4 text-sm font-semibold text-heading" x-text="$t('home.testimonials.{{ $id }}.name')"></figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-brand-500 px-8 py-14 text-center text-white">
            <h2 class="text-title-sm font-bold" x-text="$t('home.cta.title')"></h2>
            <p class="mx-auto mt-3 max-w-xl text-sm text-white/80" x-text="$t('home.cta.subtitle')"></p>
            <a href="{{ route('menu') }}" class="mt-7 inline-flex h-12 items-center gap-2 rounded-xl bg-white px-7 text-sm font-semibold text-brand-600 transition hover:bg-brand-50">
                <x-icon name="utensils" :size="18" /> <span x-text="$t('home.cta.button')"></span>
            </a>
        </div>
    </section>

    <x-restaurant.item-modal />
</x-layout.marketing>
