<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($tabs = [['key' => 'profile', 'icon' => 'user'], ['key' => 'restaurant', 'icon' => 'utensils'], ['key' => 'notifications', 'icon' => 'bell']])
    <div x-data="{
            tab: 'profile',
            profile: { name: $store.auth.user?.name || '', email: $store.auth.user?.email || '', role: $store.auth.user?.role || '' },
            restaurant: { name: $store.auth.user?.restaurant || 'Cantina Bella', phone: '(11) 4002-8922', address: 'Av. Paulista, 1000 — São Paulo, SP', fee: 9.9, minOrder: 30, radius: 8 },
            notif: { newOrders: true, ready: true, daily: false, marketing: false },
            saveProfile() { $store.auth.updateProfile(this.profile); $store.ui.notifySuccess($t('settings.profile.saved')); },
            saveRestaurant() { $store.ui.notifySuccess($t('settings.restaurant.saved')); },
            saveNotif() { $store.ui.notifySuccess($t('settings.notifications.saved')); }
        }">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('settings.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('settings.subtitle')"></p>
        </div>

        <div class="surface-card rounded-2xl border p-6">
            {{-- Tabs --}}
            <div class="mb-6 flex gap-1 border-b border-themed">
                @foreach ($tabs as $t)
                    <button type="button" @click="tab = '{{ $t['key'] }}'"
                        class="flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition"
                        :class="tab === '{{ $t['key'] }}' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-heading'">
                        <x-icon name="{{ $t['icon'] }}" :size="16" /> <span x-text="$t('settings.tabs.{{ $t['key'] }}')"></span>
                    </button>
                @endforeach
            </div>

            {{-- Profile --}}
            <form x-show="tab === 'profile'" @submit.prevent="saveProfile()" class="max-w-xl space-y-4">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-brand-500 text-base font-bold text-white"
                        x-text="(profile.name || '?').split(' ').slice(0,2).map(w => (w[0]||'').toUpperCase()).join('')"></span>
                    <button type="button" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('settings.profile.changePhoto')"></button>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.name')"></label>
                        <input x-model="profile.name" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.email')"></label>
                        <input x-model="profile.email" type="email" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.role')"></label>
                    <input x-model="profile.role" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                </div>
                <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('settings.profile.save')"></button>
            </form>

            {{-- Restaurant --}}
            <form x-show="tab === 'restaurant'" x-cloak @submit.prevent="saveRestaurant()" class="max-w-xl space-y-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.restaurant.name')"></label>
                        <input x-model="restaurant.name" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.restaurant.phone')"></label>
                        <input x-model="restaurant.phone" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.restaurant.address')"></label>
                    <input x-model="restaurant.address" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.restaurant.fee')"></label>
                        <input x-model="restaurant.fee" type="number" step="0.5" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.restaurant.minOrder')"></label>
                        <input x-model="restaurant.minOrder" type="number" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.restaurant.radius')"></label>
                        <input x-model="restaurant.radius" type="number" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                </div>
                <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
            </form>

            {{-- Notifications --}}
            <div x-show="tab === 'notifications'" x-cloak class="max-w-xl">
                @foreach (['newOrders', 'ready', 'daily', 'marketing'] as $key)
                    <div class="flex items-center justify-between border-b border-themed py-4 last:border-0">
                        <div>
                            <p class="text-sm font-medium text-heading" x-text="$t('settings.notifications.{{ $key }}')"></p>
                            <p class="text-xs text-muted" x-text="$t('settings.notifications.{{ $key }}Desc')"></p>
                        </div>
                        <button type="button" role="switch" :aria-checked="notif.{{ $key }}" @click="notif.{{ $key }} = !notif.{{ $key }}"
                            class="relative inline-flex h-6 w-11 items-center rounded-full transition" :class="notif.{{ $key }} ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-600'">
                            <span class="inline-block h-5 w-5 transform rounded-full bg-white transition" :class="notif.{{ $key }} ? 'translate-x-5' : 'translate-x-0.5'"></span>
                        </button>
                    </div>
                @endforeach
                <button type="button" @click="saveNotif()" class="mt-5 rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('common.save')"></button>
            </div>
        </div>
    </div>
</x-layout.app>
