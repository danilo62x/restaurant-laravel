<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($sales = \App\Support\RtData::salesSeries())
    @php($topItems = \App\Support\RtData::topItems())

    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="{ get m() { return window.rtHelpers.computeMetrics($store.rt.orders); },
                    get recent() { return [...$store.rt.orders].sort((a,b) => new Date(b.createdAt) - new Date(a.createdAt)).slice(0, 6); } }">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-heading" x-text="$t('dashboard.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('dashboard.welcome', { name: $store.auth.user?.name || '' })"></p>
        </div>

        {{-- KPIs --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            <x-ui.stats-card titleKey="dashboard.kpis.revenue" value="$price(m.revenueToday)" icon="dollar" accent="brand" trend="up" trendValue="14%" />
            <x-ui.stats-card titleKey="dashboard.kpis.orders" value="m.ordersToday" icon="inbox" accent="info" trend="up" trendValue="8%" />
            <x-ui.stats-card titleKey="dashboard.kpis.avgTicket" value="$price(m.avgTicket)" icon="ticket" accent="success" trend="up" trendValue="3%" />
            <x-ui.stats-card titleKey="dashboard.kpis.items" value="m.itemsSold" icon="utensils" accent="warning" />
        </div>

        {{-- Charts --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.salesTitle')"></h3>
                <div class="mt-4" x-data="salesChart()" x-init="render()" x-ref="el"></div>
            </div>
            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.topTitle')"></h3>
                <div class="mt-4" x-data="topChart()" x-init="render()" x-ref="el"></div>
            </div>
        </div>

        {{-- Recent orders + ranking --}}
        <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 xl:col-span-2">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.recentOrders')"></h3>
                    <a href="{{ route('app.kitchen') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700" x-text="$t('common.viewAll')"></a>
                </div>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed text-muted">
                                <th class="pb-2 pr-4 font-medium" x-text="$t('kds.columns.code')"></th>
                                <th class="pb-2 pr-4 font-medium" x-text="$t('kds.columns.customer')"></th>
                                <th class="pb-2 pr-4 font-medium" x-text="$t('kds.columns.status')"></th>
                                <th class="pb-2 pr-4 font-medium" x-text="$t('kds.columns.time')"></th>
                                <th class="pb-2 text-right font-medium" x-text="$t('kds.columns.total')"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="o in recent" :key="o.code">
                                <tr class="border-b border-themed last:border-0">
                                    <td class="py-3 pr-4 font-medium text-heading" x-text="o.code"></td>
                                    <td class="py-3 pr-4 text-muted" x-text="o.customer"></td>
                                    <td class="py-3 pr-4"><x-restaurant.status-pill status="o.status" size="sm" /></td>
                                    <td class="py-3 pr-4 text-muted" x-text="$time(o.createdAt)"></td>
                                    <td class="py-3 text-right font-semibold text-heading" x-text="$price(o.total)"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="surface-card rounded-2xl border p-5">
                <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.topRanking')"></h3>
                <ul class="mt-4 space-y-4">
                    @foreach ($topItems as $i => $item)
                        <li class="flex items-center gap-3">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-brand-50 text-xs font-bold text-brand-600 dark:bg-brand-500/15">{{ $i + 1 }}</span>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-heading" x-text="$t('menu.items.{{ $item['nameKey'] }}.name')"></p>
                                <p class="text-xs text-muted" x-text="$t('dashboard.unitsSold', { count: {{ $item['sold'] }} })"></p>
                            </div>
                            <span class="text-sm font-semibold text-brand-600 dark:text-brand-400" x-text="$compact({{ $item['revenue'] }})"></span>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-5 flex items-center gap-2 rounded-xl bg-success-50 p-3 text-sm dark:bg-success-500/10">
                    <x-icon name="check-circle" :size="18" class="text-success-600" />
                    <span class="text-success-700 dark:text-success-500" x-text="$t('dashboard.kitchenOk', { count: m.activeOrders })"></span>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const RT_SALES = @json($sales);
            const RT_TOP = @json($topItems);

            function chartBase() {
                const dark = Alpine.store('ui').darkMode;
                const fg = dark ? '#98a2b3' : '#667085';
                const grid = dark ? '#1f2937' : '#e4e7ec';
                return {
                    chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
                    grid: { borderColor: grid, strokeDashArray: 4 },
                    tooltip: { theme: dark ? 'dark' : 'light' },
                    legend: { labels: { colors: fg } },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                };
            }

            function salesChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'area', height: 300 },
                            colors: ['#465fff', '#12b76a'],
                            fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
                            legend: { ...base.legend, show: true, position: 'top' },
                            xaxis: { categories: RT_SALES.categories },
                            yaxis: { labels: { formatter: (v) => window.rtHelpers.formatCompact(v) } },
                            series: [
                                { name: $t('dashboard.revenueLegend'), data: RT_SALES.revenue },
                                { name: $t('dashboard.ordersLegend'), data: RT_SALES.orders },
                            ],
                        });
                        this.chart.render();
                    },
                };
            }

            function topChart() {
                return {
                    chart: null,
                    render() {
                        const base = chartBase();
                        this.chart = new ApexCharts(this.$refs.el, {
                            ...base,
                            chart: { ...base.chart, type: 'bar', height: 300 },
                            plotOptions: { bar: { horizontal: true, borderRadius: 4, distributed: true, barHeight: '62%' } },
                            colors: ['#465fff', '#12b76a', '#f79009', '#0ba5ec', '#f04438'],
                            legend: { show: false },
                            dataLabels: { enabled: true },
                            xaxis: { categories: RT_TOP.map(i => $t('menu.items.' + i.nameKey + '.name')) },
                            series: [{ name: $t('dashboard.soldLegend'), data: RT_TOP.map(i => i.sold) }],
                        });
                        this.chart.render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
