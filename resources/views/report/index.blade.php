<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-xl text-gray-900 leading-tight">Laporan & Analitik</h2>
                <p class="text-sm text-gray-500 mt-0.5">Pantau performa bisnis barbershop secara menyeluruh.</p>
            </div>
            <a id="btn-export" href="#" target="_blank"
               class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 text-white text-sm font-semibold rounded-lg hover:bg-emerald-700 transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Export Excel (.xlsx)
            </a>
        </div>
    </x-slot>

    <div class="py-6" x-data="reportDashboard()" x-init="init()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            {{-- FILTER BAR --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide mr-1">Periode</span>
                    <template x-for="preset in presets" :key="preset.key">
                        <button @click="applyPreset(preset.key)"
                                :class="activePreset === preset.key ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                                class="px-3 py-1.5 rounded-lg text-xs font-medium transition"
                                x-text="preset.label"></button>
                    </template>
                </div>
                <div class="flex flex-wrap items-end gap-3">
                    <div class="flex items-center gap-2">
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Dari</label>
                            <input type="date" x-model="dateFrom" @change="activePreset='custom'; loadData()"
                                   class="text-sm border border-gray-300 rounded-lg px-3 py-1.5 focus:ring-2 focus:ring-gray-400 focus:outline-none">
                        </div>
                        <span class="text-gray-400 mt-5">–</span>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Sampai</label>
                            <input type="date" x-model="dateTo" @change="activePreset='custom'; loadData()"
                                   class="text-sm border border-gray-300 rounded-lg px-3 py-1.5 focus:ring-2 focus:ring-gray-400 focus:outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Tampilan Tren</label>
                        <select x-model="groupBy" @change="loadData()"
                                class="text-sm border border-gray-300 rounded-lg px-3 py-1.5 focus:ring-2 focus:ring-gray-400 focus:outline-none">
                            <option value="day">Harian</option>
                            <option value="week">Mingguan</option>
                            <option value="month">Bulanan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Status</label>
                        <select x-model="filterStatus" @change="loadData()"
                                class="text-sm border border-gray-300 rounded-lg px-3 py-1.5 focus:ring-2 focus:ring-gray-400 focus:outline-none">
                            <option value="">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Dikonfirmasi</option>
                            <option value="in_progress">Berlangsung</option>
                            <option value="completed">Selesai</option>
                            <option value="cancelled">Dibatalkan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Kapster</label>
                        <select x-model="filterStaff" @change="loadData()"
                                class="text-sm border border-gray-300 rounded-lg px-3 py-1.5 focus:ring-2 focus:ring-gray-400 focus:outline-none">
                            <option value="">Semua Kapster</option>
                            @foreach($staffList as $staff)
                                <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button @click="loadData()"
                            class="px-4 py-1.5 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-black transition flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Terapkan
                    </button>
                </div>
            </div>

            {{-- LOADING --}}
            <div x-show="loading" class="text-center py-12 text-gray-400 text-sm">
                <svg class="animate-spin inline w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                </svg>
                Memuat data laporan...
            </div>

            <div x-show="!loading" style="display:none">

                {{-- KPI CARDS --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Pendapatan</span>
                            <div class="w-9 h-9 bg-emerald-50 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                        </div>
                        <p class="text-2xl font-bold text-gray-900 truncate" x-text="formatCurrency(kpi.total_revenue)">—</p>
                        <p class="text-xs text-gray-400 mt-1">Dari booking lunas</p>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Total Booking</span>
                            <div class="w-9 h-9 bg-blue-50 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        </div>
                        <p class="text-2xl font-bold text-gray-900" x-text="(kpi.total_bookings ?? 0).toLocaleString('id-ID')">—</p>
                        <p class="text-xs text-gray-400 mt-1">
                            <span class="text-emerald-600 font-semibold" x-text="kpi.completed_bookings ?? 0"></span> selesai ·
                            <span class="text-red-500 font-semibold" x-text="kpi.cancelled_bookings ?? 0"></span> batal
                        </p>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Rata-rata Order</span>
                            <div class="w-9 h-9 bg-violet-50 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            </div>
                        </div>
                        <p class="text-2xl font-bold text-gray-900 truncate" x-text="formatCurrency(kpi.avg_order_value)">—</p>
                        <p class="text-xs text-gray-400 mt-1">Per transaksi lunas</p>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Tingkat Selesai</span>
                            <div class="w-9 h-9 bg-amber-50 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                        </div>
                        <p class="text-2xl font-bold text-gray-900" x-text="(kpi.completion_rate ?? 0) + '%'">—</p>
                        <p class="text-xs text-gray-400 mt-1">
                            Dibatal: <span class="text-red-500 font-semibold" x-text="(kpi.cancellation_rate ?? 0) + '%'"></span>
                        </p>
                    </div>
                </div>

                {{-- TREND CHART --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mt-5">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <div>
                            <h3 class="font-semibold text-gray-900">Tren Pendapatan & Booking</h3>
                            <p class="text-xs text-gray-400 mt-0.5">Pendapatan (Rp) dan jumlah booking per periode waktu</p>
                        </div>
                        <div class="flex gap-4 text-xs text-gray-500">
                            <span class="flex items-center gap-1.5"><span class="w-3 h-1 bg-emerald-500 inline-block rounded"></span>Pendapatan</span>
                            <span class="flex items-center gap-1.5"><span class="w-3 h-1 bg-blue-500 inline-block rounded"></span>Booking</span>
                        </div>
                    </div>
                    <div id="chart-revenue-trend" style="min-height:280px"></div>
                </div>

                {{-- TOP SERVICES + STATUS --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-5">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                        <h3 class="font-semibold text-gray-900 mb-0.5">Layanan Terpopuler</h3>
                        <p class="text-xs text-gray-400 mb-4">Berdasarkan jumlah pemesanan dalam periode ini</p>
                        <div id="chart-top-services" style="min-height:260px"></div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                        <h3 class="font-semibold text-gray-900 mb-0.5">Distribusi Status Booking</h3>
                        <p class="text-xs text-gray-400 mb-4">Proporsi setiap status booking dalam periode ini</p>
                        <div id="chart-booking-status" style="min-height:260px"></div>
                    </div>
                </div>

                {{-- CUSTOMER GROWTH + PAYMENT --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mt-5">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 lg:col-span-2">
                        <h3 class="font-semibold text-gray-900 mb-0.5">Pertumbuhan Customer Baru</h3>
                        <p class="text-xs text-gray-400 mb-4">Jumlah customer baru per periode, tidak mengikuti filter Status dan Kapster</p>
                        <div id="chart-customer-growth" style="min-height:220px"></div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                        <h3 class="font-semibold text-gray-900 mb-0.5">Metode Pembayaran</h3>
                        <p class="text-xs text-gray-400 mb-4">Distribusi metode bayar (lunas)</p>
                        <div id="chart-payment-methods" style="min-height:220px"></div>
                    </div>
                </div>

                {{-- HOURLY + REVENUE BY SERVICE --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-5">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                        <h3 class="font-semibold text-gray-900 mb-0.5">Distribusi Jam Booking</h3>
                        <p class="text-xs text-gray-400 mb-4">Jam-jam tersibuk menerima booking</p>
                        <div id="chart-hourly" style="min-height:220px"></div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                        <h3 class="font-semibold text-gray-900 mb-0.5">Pendapatan per Layanan</h3>
                        <p class="text-xs text-gray-400 mb-4">Kontribusi pendapatan dari booking lunas, sebelum diskon</p>
                        <div id="chart-revenue-service" style="min-height:220px"></div>
                    </div>
                </div>

                {{-- STAFF PERFORMANCE TABLE --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mt-5">
                    <h3 class="font-semibold text-gray-900 mb-0.5">Performa Kapster</h3>
                    <p class="text-xs text-gray-400 mb-4">Ringkasan kinerja setiap kapster dalam periode yang dipilih</p>

                    <div x-show="staffData.length === 0" class="text-center py-10 text-gray-300">
                        <svg class="w-10 h-10 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <p class="text-sm text-gray-400">Tidak ada data kapster untuk periode ini.</p>
                    </div>

                    <div x-show="staffData.length > 0" class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-100">
                                    <th class="text-left py-2.5 px-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Kapster</th>
                                    <th class="text-center py-2.5 px-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Total</th>
                                    <th class="text-center py-2.5 px-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Selesai</th>
                                    <th class="text-center py-2.5 px-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Batal</th>
                                    <th class="text-right py-2.5 px-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Pendapatan</th>
                                    <th class="text-right py-2.5 px-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Rata-rata</th>
                                    <th class="text-left py-2.5 px-3 text-xs font-semibold text-gray-400 uppercase tracking-wide">Selesai %</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(s, i) in staffData" :key="i">
                                    <tr class="border-b border-gray-50 hover:bg-gray-50/60 transition-colors">
                                        <td class="py-3 px-3">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-7 h-7 rounded-full bg-gray-900 text-white text-xs flex items-center justify-center font-bold flex-shrink-0"
                                                     x-text="s.name.charAt(0).toUpperCase()"></div>
                                                <span class="font-medium text-gray-900" x-text="s.name"></span>
                                            </div>
                                        </td>
                                        <td class="py-3 px-3 text-center font-semibold text-gray-900" x-text="s.total_bookings"></td>
                                        <td class="py-3 px-3 text-center">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700" x-text="s.completed"></span>
                                        </td>
                                        <td class="py-3 px-3 text-center">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700" x-text="s.cancelled"></span>
                                        </td>
                                        <td class="py-3 px-3 text-right font-semibold text-emerald-700" x-text="formatCurrency(s.revenue)"></td>
                                        <td class="py-3 px-3 text-right text-gray-500" x-text="formatCurrency(s.avg_revenue)"></td>
                                        <td class="py-3 px-3 w-36">
                                            <div class="flex items-center gap-2">
                                                <div class="flex-1 bg-gray-100 rounded-full h-1.5 overflow-hidden">
                                                    <div class="bg-emerald-500 h-full rounded-full transition-all duration-500"
                                                         :style="'width:' + Math.min(s.completion_rate, 100) + '%'"></div>
                                                </div>
                                                <span class="text-xs text-gray-600 w-9 text-right shrink-0" x-text="s.completion_rate + '%'"></span>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>{{-- /!loading --}}
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.54.0/dist/apexcharts.min.js"></script>
    <script>
    function reportDashboard() {
        return {
            loading: false,
            dateFrom: '',
            dateTo: '',
            groupBy: 'day',
            filterStatus: '',
            filterStaff: '',
            activePreset: 'month',
            kpi: { total_revenue:0, total_bookings:0, completed_bookings:0, cancelled_bookings:0, avg_order_value:0, completion_rate:0, cancellation_rate:0 },
            staffData: [],
            charts: {},

            presets: [
                { key:'today', label:'Hari Ini' },
                { key:'7d',    label:'7 Hari'   },
                { key:'30d',   label:'30 Hari'  },
                { key:'month', label:'Bulan Ini'},
                { key:'3m',    label:'3 Bulan'  },
                { key:'year',  label:'Tahun Ini'},
                { key:'custom',label:'Custom'   },
            ],

            init() {
                this.applyPreset('month');
            },

            applyPreset(key) {
                this.activePreset = key;
                if (key === 'custom') return;
                const today = new Date();
                // Use local date (not UTC) to avoid off-by-one for UTC+7 users after midnight
                const fmt = d => [
                    d.getFullYear(),
                    String(d.getMonth() + 1).padStart(2, '0'),
                    String(d.getDate()).padStart(2, '0'),
                ].join('-');
                const sub = (d, n) => { const r = new Date(d); r.setDate(r.getDate() - n); return r; };
                const map = {
                    today: [fmt(today), fmt(today)],
                    '7d':  [fmt(sub(today, 6)), fmt(today)],
                    '30d': [fmt(sub(today, 29)), fmt(today)],
                    month: [fmt(new Date(today.getFullYear(), today.getMonth(), 1)), fmt(today)],
                    '3m':  [fmt(sub(today, 89)), fmt(today)],
                    year:  [today.getFullYear() + '-01-01', fmt(today)],
                };
                [this.dateFrom, this.dateTo] = map[key];
                this.loadData();
            },

            async loadData() {
                this.loading = true;
                this.updateExportLink();
                let chartData = null;
                try {
                    const p = new URLSearchParams({ date_from: this.dateFrom, date_to: this.dateTo, group_by: this.groupBy, status: this.filterStatus, staff_id: this.filterStaff });
                    const res  = await fetch('{{ route("laporan.data") }}?' + p, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    const data = await res.json();
                    this.kpi       = data.kpi ?? {};
                    this.staffData = data.staff_performance ?? [];
                    chartData = data;
                } catch(e) {
                    console.error('Report fetch error:', e);
                } finally {
                    // Set loading=false FIRST so Alpine shows the chart containers in the DOM,
                    // then $nextTick fires after that DOM update, guaranteeing non-zero sized elements.
                    this.loading = false;
                }
                if (chartData) {
                    await this.$nextTick();
                    this.renderAll(chartData);
                }
            },

            updateExportLink() {
                const p = new URLSearchParams({ date_from: this.dateFrom, date_to: this.dateTo, status: this.filterStatus, staff_id: this.filterStaff });
                const el = document.getElementById('btn-export');
                if (el) el.href = '{{ route("laporan.export") }}?' + p;
            },

            formatCurrency(v) {
                if (v === undefined || v === null) return '—';
                return 'Rp ' + Number(v).toLocaleString('id-ID', { maximumFractionDigits: 0 });
            },

            destroy(id) {
                if (this.charts[id]) { this.charts[id].destroy(); delete this.charts[id]; }
            },

            emptyHtml(msg = 'Tidak ada data untuk periode ini') {
                return `<div class="flex flex-col items-center justify-center h-40 text-gray-300">
                    <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <p class="text-sm">${msg}</p></div>`;
            },

            renderAll(data) {
                this.renderRevenueTrend(data.revenue_trend);
                this.renderTopServices(data.top_services);
                this.renderBookingStatus(data.booking_status);
                this.renderCustomerGrowth(data.customer_growth);
                this.renderPaymentMethods(data.payment_methods);
                this.renderHourly(data.hourly_distribution);
                this.renderRevenueService(data.revenue_by_service);
            },

            renderRevenueTrend(d) {
                this.destroy('rt');
                const el = document.getElementById('chart-revenue-trend');
                if (!d?.labels?.length) { el.innerHTML = this.emptyHtml(); return; }
                this.charts['rt'] = new ApexCharts(el, {
                    chart: { type:'area', height:280, toolbar:{show:false}, zoom:{enabled:false}, fontFamily:'inherit' },
                    series: [
                        { name:'Pendapatan (Rp)', type:'area', data: d.revenue },
                        { name:'Booking',          type:'line', data: d.bookings },
                    ],
                    xaxis: { categories: d.labels, labels:{ rotate:-30, style:{fontSize:'11px'} }, tickAmount: Math.min(d.labels.length, 12) },
                    yaxis: [
                        { seriesName:'Pendapatan (Rp)', labels:{ formatter: v => 'Rp ' + Number(v).toLocaleString('id-ID',{maximumFractionDigits:0}) }, title:{text:'Pendapatan (Rp)',style:{fontSize:'11px',fontWeight:500}} },
                        { seriesName:'Booking', opposite:true, labels:{ formatter: v => Math.floor(v) }, title:{text:'Booking',style:{fontSize:'11px',fontWeight:500}} },
                    ],
                    stroke: { curve:'smooth', width:[2,2] },
                    fill: { type:['gradient','solid'], gradient:{ opacityFrom:0.3, opacityTo:0.02 } },
                    colors: ['#10B981','#3B82F6'],
                    dataLabels: { enabled:false },
                    tooltip: { shared:true, y:[
                        { formatter: v => 'Rp ' + Number(v).toLocaleString('id-ID',{maximumFractionDigits:0}) },
                        { formatter: v => v + ' booking' },
                    ]},
                    grid: { borderColor:'#f3f4f6', strokeDashArray:4 },
                    legend: { show:false },
                });
                this.charts['rt'].render();
            },

            renderTopServices(d) {
                this.destroy('ts');
                const el = document.getElementById('chart-top-services');
                if (!d?.labels?.length) { el.innerHTML = this.emptyHtml(); return; }
                this.charts['ts'] = new ApexCharts(el, {
                    chart: { type:'bar', height:260, toolbar:{show:false}, fontFamily:'inherit' },
                    series: [{ name:'Jumlah', data: d.qty }],
                    xaxis: { categories: d.labels, labels:{ style:{fontSize:'11px'} } },
                    yaxis: { labels:{ formatter: v => Math.floor(v) } },
                    plotOptions: { bar:{ borderRadius:4, distributed:true, columnWidth:'60%' } },
                    colors: ['#6366F1','#8B5CF6','#EC4899','#EF4444','#F59E0B','#10B981','#3B82F6','#14B8A6','#F97316','#84CC16'],
                    dataLabels: { enabled:false },
                    tooltip: { y:{ formatter: v => v + ' layanan' } },
                    grid: { borderColor:'#f3f4f6', strokeDashArray:4 },
                    legend: { show:false },
                });
                this.charts['ts'].render();
            },

            renderBookingStatus(d) {
                this.destroy('bs');
                const el = document.getElementById('chart-booking-status');
                if (!d?.labels?.length) { el.innerHTML = this.emptyHtml(); return; }
                this.charts['bs'] = new ApexCharts(el, {
                    chart: { type:'donut', height:260, fontFamily:'inherit' },
                    series: d.values,
                    labels: d.labels,
                    colors: d.colors,
                    dataLabels: { enabled:true, formatter:(v,o) => o.w.config.series[o.seriesIndex] },
                    legend: { position:'bottom', fontSize:'12px' },
                    tooltip: { y:{ formatter: v => v + ' booking' } },
                    plotOptions: { pie:{ donut:{ size:'60%', labels:{ show:true, total:{ show:true, label:'Total', formatter: w => w.globals.seriesTotals.reduce((a,b)=>a+b,0) } } } } },
                });
                this.charts['bs'].render();
            },

            renderCustomerGrowth(d) {
                this.destroy('cg');
                const el = document.getElementById('chart-customer-growth');
                if (!d?.labels?.length) { el.innerHTML = this.emptyHtml('Belum ada customer baru terdaftar'); return; }
                this.charts['cg'] = new ApexCharts(el, {
                    chart: { type:'area', height:220, toolbar:{show:false}, zoom:{enabled:false}, fontFamily:'inherit' },
                    series: [{ name:'Customer Baru', data: d.values }],
                    xaxis: { categories: d.labels, labels:{ rotate:-30, style:{fontSize:'11px'} }, tickAmount: Math.min(d.labels.length,12) },
                    yaxis: { labels:{ formatter: v => Math.floor(v) } },
                    stroke: { curve:'smooth', width:2 },
                    fill: { type:'gradient', gradient:{ opacityFrom:0.35, opacityTo:0.03 } },
                    colors: ['#8B5CF6'],
                    dataLabels: { enabled:false },
                    tooltip: { y:{ formatter: v => v + ' customer' } },
                    grid: { borderColor:'#f3f4f6', strokeDashArray:4 },
                });
                this.charts['cg'].render();
            },

            renderPaymentMethods(d) {
                this.destroy('pm');
                const el = document.getElementById('chart-payment-methods');
                if (!d?.labels?.length) { el.innerHTML = this.emptyHtml('Belum ada pembayaran'); return; }
                this.charts['pm'] = new ApexCharts(el, {
                    chart: { type:'donut', height:220, fontFamily:'inherit' },
                    series: d.counts,
                    labels: d.labels,
                    colors: ['#10B981','#6366F1','#F59E0B'],
                    dataLabels: { enabled:true, formatter:(v,o) => o.w.config.series[o.seriesIndex] },
                    legend: { position:'bottom', fontSize:'12px' },
                    tooltip: { y:{ formatter: v => v + ' transaksi' } },
                    plotOptions: { pie:{ donut:{ size:'60%' } } },
                });
                this.charts['pm'].render();
            },

            renderHourly(d) {
                this.destroy('hd');
                const el = document.getElementById('chart-hourly');
                if (!d?.labels?.length) { el.innerHTML = this.emptyHtml(); return; }
                this.charts['hd'] = new ApexCharts(el, {
                    chart: { type:'bar', height:220, toolbar:{show:false}, fontFamily:'inherit' },
                    series: [{ name:'Booking', data: d.values }],
                    xaxis: { categories: d.labels, labels:{ style:{fontSize:'10px'} } },
                    yaxis: { labels:{ formatter: v => Math.floor(v) } },
                    plotOptions: { bar:{ borderRadius:3, columnWidth:'65%' } },
                    colors: ['#3B82F6'],
                    dataLabels: { enabled:false },
                    tooltip: { y:{ formatter: v => v + ' booking' } },
                    grid: { borderColor:'#f3f4f6', strokeDashArray:4 },
                });
                this.charts['hd'].render();
            },

            renderRevenueService(d) {
                this.destroy('rs');
                const el = document.getElementById('chart-revenue-service');
                if (!d?.labels?.length) { el.innerHTML = this.emptyHtml(); return; }
                this.charts['rs'] = new ApexCharts(el, {
                    chart: { type:'bar', height:220, toolbar:{show:false}, fontFamily:'inherit' },
                    series: [{ name:'Pendapatan', data: d.values }],
                    xaxis: { categories: d.labels, labels:{ style:{fontSize:'10px'} } },
                    yaxis: { labels:{ formatter: v => 'Rp ' + Number(v/1000).toLocaleString('id-ID',{maximumFractionDigits:0}) + 'K' } },
                    plotOptions: { bar:{ borderRadius:4, horizontal:true } },
                    colors: ['#10B981'],
                    dataLabels: { enabled:false },
                    tooltip: { y:{ formatter: v => 'Rp ' + Number(v).toLocaleString('id-ID',{maximumFractionDigits:0}) } },
                    grid: { borderColor:'#f3f4f6', strokeDashArray:4 },
                });
                this.charts['rs'].render();
            },
        };
    }
    </script>
    @endpush
</x-app-layout>
