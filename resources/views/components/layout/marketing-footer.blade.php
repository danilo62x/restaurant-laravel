<footer class="border-t border-themed surface-card" x-data>
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-4">
            <div class="max-w-sm">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500 text-white">
                        <x-icon name="utensils" :size="18" />
                    </span>
                    <span class="text-lg font-bold text-heading" x-text="$t('brand')"></span>
                </a>
                <p class="mt-4 text-sm text-muted" x-text="$t('footer.tagline')"></p>
                <div class="mt-4 flex items-center gap-3">
                    @foreach (['instagram', 'facebook', 'globe'] as $icon)
                        <a href="#" aria-label="{{ $icon }}"
                            class="flex h-9 w-9 items-center justify-center rounded-full border border-themed text-muted transition hover:text-brand-500">
                            <x-icon name="{{ $icon }}" :size="16" />
                        </a>
                    @endforeach
                </div>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-heading" x-text="$t('footer.menu')"></h4>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('menu') }}" class="text-muted transition hover:text-brand-600" x-text="$t('nav.menu')"></a></li>
                    <li><a href="{{ route('cart') }}" class="text-muted transition hover:text-brand-600" x-text="$t('nav.cart')"></a></li>
                    <li><a href="{{ route('about') }}" class="text-muted transition hover:text-brand-600" x-text="$t('nav.about')"></a></li>
                    <li><a href="{{ route('contact') }}" class="text-muted transition hover:text-brand-600" x-text="$t('nav.contact')"></a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-heading" x-text="$t('footer.hours')"></h4>
                <ul class="mt-3 space-y-2 text-sm text-muted">
                    <li><span x-text="$t('footer.weekdays')"></span>: 11h – 23h</li>
                    <li><span x-text="$t('footer.weekend')"></span>: 11h – 00h</li>
                    <li class="flex items-center gap-1.5 text-success-600">
                        <span class="h-2 w-2 rounded-full bg-success-500"></span> <span x-text="$t('footer.openNow')"></span>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-heading" x-text="$t('footer.contact')"></h4>
                <ul class="mt-3 space-y-2 text-sm text-muted">
                    <li class="flex items-center gap-2"><x-icon name="map-pin" :size="15" /> <span x-text="$t('footer.address')"></span></li>
                    <li class="flex items-center gap-2"><x-icon name="phone" :size="15" /> (11) 4002-8922</li>
                    <li class="flex items-center gap-2"><x-icon name="mail" :size="15" /> contato@cantinabella.com</li>
                </ul>
            </div>
        </div>

        <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-themed pt-6 sm:flex-row">
            <p class="text-xs text-muted">© {{ date('Y') }} <span x-text="$t('brand')"></span>. <span x-text="$t('footer.rights')"></span></p>
            <p class="text-xs text-muted" x-text="$t('footer.madeWith')"></p>
        </div>
    </div>
</footer>
