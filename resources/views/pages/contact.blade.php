<x-layout.marketing :pageTitle="$pageTitle ?? null">
    @php($info = [['icon' => 'map-pin', 'key' => 'address'], ['icon' => 'phone', 'key' => 'phone'], ['icon' => 'mail', 'key' => 'email'], ['icon' => 'clock', 'key' => 'hours']])
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-10 text-center">
            <h1 class="text-title-sm font-bold text-heading" x-text="$t('contact.title')"></h1>
            <p class="mt-2 text-sm text-muted" x-text="$t('contact.subtitle')"></p>
        </div>

        <div class="grid gap-8 lg:grid-cols-[1fr_360px]">
            <div class="surface-card rounded-2xl border p-6 sm:p-8"
                x-data="{
                    name: '', email: '', subject: '', message: '', sending: false, errors: {},
                    submit() {
                        this.errors = {};
                        if (!this.name.trim()) this.errors.name = $t('contact.errors.name');
                        if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(this.email)) this.errors.email = $t('contact.errors.email');
                        if (this.message.trim().length < 10) this.errors.message = $t('contact.errors.message');
                        if (Object.keys(this.errors).length) return;
                        this.sending = true;
                        setTimeout(() => {
                            $store.ui.notifySuccess($t('contact.success'));
                            this.name = this.email = this.subject = this.message = '';
                            this.sending = false;
                        }, 600);
                    }
                }">
                <form @submit.prevent="submit()" class="space-y-4">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.form.name')"></label>
                            <input x-model="name" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                            <p x-show="errors.name" class="mt-1 text-xs text-error-500" x-text="errors.name"></p>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.form.email')"></label>
                            <input x-model="email" type="email" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                            <p x-show="errors.email" class="mt-1 text-xs text-error-500" x-text="errors.email"></p>
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.form.subject')"></label>
                        <input x-model="subject" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.form.message')"></label>
                        <textarea x-model="message" rows="5" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2 text-sm text-body"></textarea>
                        <p x-show="errors.message" class="mt-1 text-xs text-error-500" x-text="errors.message"></p>
                    </div>
                    <button type="submit" :disabled="sending"
                        class="flex h-11 items-center justify-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-60">
                        <x-icon name="mail" :size="16" /> <span x-text="sending ? $t('contact.form.sending') : $t('contact.form.send')"></span>
                    </button>
                </form>
            </div>

            <aside class="space-y-4">
                @foreach ($info as $i)
                    <div class="surface-card flex gap-4 rounded-2xl border p-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon name="{{ $i['icon'] }}" :size="20" />
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-heading" x-text="$t('contact.info.{{ $i['key'] }}')"></p>
                            <p class="mt-0.5 text-sm text-muted" x-text="$t('contact.info.{{ $i['key'] }}Value')"></p>
                        </div>
                    </div>
                @endforeach
            </aside>
        </div>
    </div>
</x-layout.marketing>
