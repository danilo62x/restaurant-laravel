<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($categories = \App\Support\RtData::categories())
    <div x-data="{
            modalOpen: false,
            editing: null,
            page: 1,
            pageSize: 8,
            form: { name: '', category: 'principais', price: 0, available: true },
            errors: {},
            get paged() {
                const start = (this.page - 1) * this.pageSize;
                return $store.rt.items.slice(start, start + this.pageSize);
            },
            get totalPages() { return Math.max(1, Math.ceil($store.rt.items.length / this.pageSize)); },
            openCreate() {
                this.editing = null;
                this.form = { name: '', category: 'principais', price: 0, available: true };
                this.errors = {};
                this.modalOpen = true;
            },
            openEdit(item) {
                this.editing = item;
                this.form = { name: $t('menu.items.' + item.slug + '.name'), category: item.category, price: item.price, available: item.available };
                this.errors = {};
                this.modalOpen = true;
            },
            save() {
                this.errors = {};
                if (!String(this.form.name).trim()) this.errors.name = $t('manage.errors.name');
                if (this.form.price === '' || Number(this.form.price) < 0 || isNaN(Number(this.form.price))) this.errors.price = $t('manage.errors.price');
                if (Object.keys(this.errors).length) return;
                if (this.editing) {
                    $store.rt.updateItem(this.editing.id, { category: this.form.category, price: Number(this.form.price), available: this.form.available });
                    $store.ui.notifySuccess($t('manage.updated'));
                } else {
                    $store.rt.addItem({
                        slug: this.form.name.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, ''),
                        category: this.form.category, price: Number(this.form.price), tags: [], available: this.form.available,
                    });
                    $store.ui.notifySuccess($t('manage.created'));
                }
                this.modalOpen = false;
            },
            remove(item) { $store.rt.removeItem(item.id); $store.ui.notifySuccess($t('manage.removed')); }
        }">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-heading" x-text="$t('manage.title')"></h1>
                <p class="mt-1 text-sm text-muted" x-text="$t('manage.subtitle')"></p>
            </div>
            <button type="button" @click="openCreate()" class="flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                <x-icon name="plus" :size="16" /> <span x-text="$t('manage.new')"></span>
            </button>
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('manage.columns.name')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('manage.columns.category')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('manage.columns.price')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('manage.columns.status')"></th>
                            <th class="px-5 py-3 text-right font-medium" x-text="$t('manage.columns.actions')"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="item in paged" :key="item.id">
                            <tr class="border-b border-themed last:border-0">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <img :src="item.image" alt="" class="h-10 w-10 rounded-lg object-cover" />
                                        <span class="font-medium text-heading" x-text="$t('menu.items.' + item.slug + '.name')"></span>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-muted" x-text="$t('categories.' + item.category)"></td>
                                <td class="px-5 py-3 font-medium text-heading" x-text="$price(item.price)"></td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                        :class="item.available ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300'">
                                        <span class="h-1.5 w-1.5 rounded-full" :class="item.available ? 'bg-success-500' : 'bg-gray-400'"></span>
                                        <span x-text="item.available ? $t('manage.available') : $t('manage.unavailable')"></span>
                                    </span>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <button type="button" role="switch" :aria-checked="item.available" @click="$store.rt.toggleAvailable(item.id)"
                                            class="relative inline-flex h-5 w-9 items-center rounded-full transition" :class="item.available ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-600'">
                                            <span class="inline-block h-4 w-4 transform rounded-full bg-white transition" :class="item.available ? 'translate-x-4' : 'translate-x-0.5'"></span>
                                        </button>
                                        <button type="button" @click="openEdit(item)" :aria-label="$t('common.edit')"
                                            class="ml-2 flex h-8 w-8 items-center justify-center rounded-lg text-muted hover:bg-gray-100 hover:text-brand-600 dark:hover:bg-gray-800">
                                            <x-icon name="edit" :size="16" />
                                        </button>
                                        <button type="button" @click="remove(item)" :aria-label="$t('common.delete')"
                                            class="flex h-8 w-8 items-center justify-center rounded-lg text-muted hover:bg-error-50 hover:text-error-500 dark:hover:bg-error-500/10">
                                            <x-icon name="trash" :size="16" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div class="flex items-center justify-between border-t border-themed px-5 py-3 text-sm" x-show="totalPages > 1">
                <button type="button" @click="page = Math.max(1, page - 1)" :disabled="page <= 1"
                    class="rounded-lg border border-themed px-3 py-1.5 font-medium text-body disabled:opacity-40" x-text="$t('common.previous')"></button>
                <span class="text-muted" x-text="page + ' / ' + totalPages"></span>
                <button type="button" @click="page = Math.min(totalPages, page + 1)" :disabled="page >= totalPages"
                    class="rounded-lg border border-themed px-3 py-1.5 font-medium text-body disabled:opacity-40" x-text="$t('common.next')"></button>
            </div>
        </div>

        {{-- Create / edit modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-gray-900/50" @click="modalOpen = false"></div>
            <div x-show="modalOpen" x-transition class="surface-card relative z-10 w-full max-w-lg rounded-2xl border p-6 shadow-theme-xl" role="dialog">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-heading" x-text="editing ? $t('manage.editTitle') : $t('manage.newTitle')"></h2>
                    <button type="button" @click="modalOpen = false" class="flex h-9 w-9 items-center justify-center rounded-full text-muted hover:text-heading"><x-icon name="x" :size="20" /></button>
                </div>
                <form @submit.prevent="save()" class="space-y-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('manage.columns.name')"></label>
                        <input x-model="form.name" :placeholder="$t('manage.namePlaceholder')"
                            class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body placeholder:text-muted" />
                        <p x-show="errors.name" class="mt-1 text-xs text-error-500" x-text="errors.name"></p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('manage.columns.category')"></label>
                            <select x-model="form.category" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
                                @foreach ($categories as $c)
                                    <option value="{{ $c['id'] }}" x-text="$t('categories.{{ $c['id'] }}')"></option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('manage.columns.price')"></label>
                            <input x-model="form.price" type="number" min="0" step="0.5"
                                class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                            <p x-show="errors.price" class="mt-1 text-xs text-error-500" x-text="errors.price"></p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-lg border border-themed px-3 py-2.5">
                        <span class="text-sm text-body" x-text="$t('manage.availableToggle')"></span>
                        <button type="button" role="switch" :aria-checked="form.available" @click="form.available = !form.available"
                            class="relative inline-flex h-6 w-11 items-center rounded-full transition" :class="form.available ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-600'">
                            <span class="inline-block h-5 w-5 transform rounded-full bg-white transition" :class="form.available ? 'translate-x-5' : 'translate-x-0.5'"></span>
                        </button>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="modalOpen = false" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600" x-text="editing ? $t('common.save') : $t('manage.create')"></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout.app>
