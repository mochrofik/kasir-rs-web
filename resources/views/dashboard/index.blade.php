<x-app-layout>
    <x-slot:title>Dashboard Analitik</x-slot>

    <div class="mb-10">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8">
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight">Ringkasan Analitik</h1>
                <p class="text-slate-500 text-sm mt-1 font-medium italic">Data real-time performa transaksi kasir RS
                    Delta Surya</p>
            </div>

            <form action="{{ route('dashboard') }}" method="GET" class="flex flex-wrap items-center gap-4">
                <!-- Period Quick Select -->
                <div class="flex bg-white p-1.5 rounded-[1.25rem] border border-slate-200 shadow-sm">
                    <button type="submit" name="period" value="now"
                        class="px-5 py-2.5 rounded-xl text-[11px] font-black uppercase tracking-wider transition-all {{ request('period') == 'now' ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
                        Hari ini
                    </button>
                    <button type="submit" name="period" value="1_week"
                        class="px-5 py-2.5 rounded-xl text-[11px] font-black uppercase tracking-wider transition-all {{ request('period') == '1_week' ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
                        1 Minggu
                    </button>
                    <button type="submit" name="period" value="1_month"
                        class="px-5 py-2.5 rounded-xl text-[11px] font-black uppercase tracking-wider transition-all {{ request('period') == '1_month' ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
                        1 Bulan
                    </button>
                    <button type="submit" name="period" value="1_year"
                        class="px-5 py-2.5 rounded-xl text-[11px] font-black uppercase tracking-wider transition-all {{ request('period') == '1_year' ? 'bg-slate-900 text-white shadow-lg' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-50' }}">
                        1 Tahun
                    </button>
                </div>

                <!-- Custom Date Range -->
                <div
                    class="flex items-center gap-3 bg-white pl-5 pr-2 py-1.5 rounded-[1.25rem] border border-slate-200 shadow-sm group focus-within:border-blue-400 transition-all">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-calendar-day text-slate-300 text-xs"></i>
                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                            class="text-[11px] font-black text-slate-600 border-none p-0 focus:ring-0 bg-transparent w-28">
                    </div>
                    <span class="text-slate-200 font-bold">-</span>
                    <input type="date" name="end_date" value="{{ request('end_date') }}"
                        class="text-[11px] font-black text-slate-600 border-none p-0 focus:ring-0 bg-transparent w-28">
                    <button type="submit"
                        class="bg-blue-50 text-blue-600 p-2 rounded-lg hover:bg-blue-600 hover:text-white transition-all">
                        <i class="fa-solid fa-arrow-right-long"></i>
                    </button>
                </div>

                @if (request()->hasAny(['period', 'start_date']))
                    <a href="{{ route('dashboard') }}"
                        class="text-[10px] font-black text-rose-500 hover:text-rose-600 uppercase tracking-widest bg-rose-50 px-4 py-3 rounded-xl border border-rose-100 transition-all">
                        Reset Filter
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <!-- Total Transactions -->
        <div
            class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm relative overflow-hidden group hover:shadow-xl hover:shadow-blue-500/5 transition-all duration-500">
            <div
                class="absolute -top-6 -right-6 p-12 opacity-[0.03] group-hover:opacity-[0.08] group-hover:scale-125 transition-all duration-700">
                <i class="fa-solid fa-receipt text-8xl text-blue-600"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Volume Transaksi</p>
            <div class="flex items-baseline gap-2">
                <h3 class="text-4xl font-black text-slate-800 tracking-tighter">{{ number_format($totalTransaction) }}
                </h3>
                <span class="text-xs font-bold text-slate-400">Bills</span>
            </div>
            <div class="mt-6">
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-[9px] font-black uppercase tracking-wider">
                    Periode Terpilih
                </span>
            </div>
        </div>

        <!-- Total Revenue -->
        <div
            class="bg-slate-900 p-8 rounded-[2.5rem] border border-slate-800 shadow-2xl relative overflow-hidden group hover:-translate-y-1 transition-all duration-500">
            <div
                class="absolute -top-6 -right-6 p-12 opacity-[0.1] group-hover:opacity-[0.15] group-hover:scale-125 transition-all duration-700">
                <i class="fa-solid fa-money-bill-trend-up text-8xl text-emerald-400"></i>
            </div>
            <p class="text-[10px] font-black text-emerald-400/50 uppercase tracking-[0.2em] mb-4">Total Pendapatan</p>
            <h3 class="text-3xl font-black text-white tracking-tight leading-none mb-1">
                <span class="text-sm font-bold text-slate-500 mr-1 italic">Rp</span>
                {{ number_format($totalRevenue, 0, ',', '.') }}
            </h3>
            <div class="mt-6 flex items-center gap-2">
                <div class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></div>
                <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Hanya Status Lunas</span>
            </div>
        </div>

        <!-- Pending Transactions -->
        @if (auth()->user()->role === 'kasir')
            <a href="{{ route('history-billings.index', ['status' => 'pending']) }}" class="block group">
        @endif
        <div
            class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm relative overflow-hidden {{ auth()->user()->role === 'kasir' ? '' : 'group' }} hover:shadow-xl hover:shadow-amber-500/5 transition-all duration-500 h-full">
            <div
                class="absolute -top-6 -right-6 p-12 opacity-[0.03] group-hover:opacity-[0.08] group-hover:scale-125 transition-all duration-700 text-amber-500">
                <i class="fa-solid fa-clock-rotate-left text-8xl"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Tagihan Tertunda</p>
            <div class="flex items-baseline gap-2">
                <h3 class="text-4xl font-black text-slate-800 tracking-tighter">{{ number_format($totalPending) }}</h3>
                <span class="text-xs font-bold text-slate-400">Antrean</span>
            </div>
            <div class="mt-6">
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full bg-amber-50 text-amber-600 text-[9px] font-black uppercase tracking-wider border border-amber-100 group-hover:bg-amber-600 group-hover:text-white transition-all">
                    Perlu Tindakan
                </span>
            </div>
        </div>
        @if (auth()->user()->role === 'kasir')
            </a>
        @endif

        <!-- Cancelled Transactions -->
        <div
            class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm relative overflow-hidden group hover:shadow-xl hover:shadow-rose-500/5 transition-all duration-500">
            <div
                class="absolute -top-6 -right-6 p-12 opacity-[0.03] group-hover:opacity-[0.08] group-hover:scale-125 transition-all duration-700 text-rose-500">
                <i class="fa-solid fa-ban text-8xl"></i>
            </div>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Tagihan Batal</p>
            <div class="flex items-baseline gap-2">
                <h3 class="text-4xl font-black text-slate-800 tracking-tighter">{{ number_format($totalCancelled) }}
                </h3>
                <span class="text-xs font-bold text-slate-400">Gagal</span>
            </div>
            <div class="mt-6">
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full bg-rose-50 text-rose-600 text-[9px] font-black uppercase tracking-wider border border-rose-100">
                    Tidak Valid
                </span>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 pb-10">
        <!-- Insurance Chart -->
        <div class="lg:col-span-1 bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm flex flex-col">
            <div class="mb-10">
                <h4 class="text-xl font-black text-slate-800 tracking-tight">Distribusi Asuransi</h4>
                <p class="text-[10px] text-slate-400 font-black uppercase tracking-[0.2em] mt-1">Berdasarkan Volume
                    Penggunaan</p>
            </div>

            <div class="relative flex-1 min-h-[300px]">
                <canvas id="insuranceChart"></canvas>
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <div class="text-center">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total</p>
                        <p class="text-2xl font-black text-slate-800">{{ $totalTransaction }}</p>
                    </div>
                </div>
            </div>

            <div id="chart-legend" class="mt-10 space-y-4">
                <!-- Legend will be populated by JS -->
            </div>
        </div>

        <!-- Revenue Trend Chart -->
        <div class="lg:col-span-2 bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm flex flex-col">
             <div class="flex items-center justify-between mb-10">
                <div>
                    <h4 class="text-xl font-black text-slate-800 tracking-tight">Tren Pendapatan</h4>
                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-[0.2em] mt-1 italic">Statistik pendapatan harian (Status Lunas)</p>
                </div>
                <div class="flex gap-2">
                    <div class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></div>
                    <div class="w-2 h-2 rounded-full bg-slate-200"></div>
                </div>
            </div>
            
            <div class="flex-1 min-h-[300px] relative">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chartData = @json($chartData);
            const trendData = @json($trendChart);
            
            // --- Insurance Doughnut Chart ---
            if (chartData && chartData.labels.length > 0) {
                const ctx = document.getElementById('insuranceChart').getContext('2d');
                const colors = ['#0f172a', '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#f97316'];

                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: chartData.labels,
                        datasets: [{
                            data: chartData.values,
                            backgroundColor: colors,
                            hoverBackgroundColor: colors,
                            borderColor: '#ffffff',
                            borderWidth: 4,
                            hoverOffset: 15,
                            borderRadius: 10
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0f172a',
                                titleFont: { size: 12, weight: 'black', family: 'Inter' },
                                bodyFont: { size: 12, family: 'Inter' },
                                padding: 16,
                                cornerRadius: 16,
                                displayColors: true,
                            }
                        },
                        cutout: '80%'
                    }
                });

                // Legend Population
                const legendContainer = document.getElementById('chart-legend');
                const totalSum = chartData.values.reduce((a, b) => a + b, 0);
                chartData.labels.forEach((label, i) => {
                    const percent = totalSum > 0 ? Math.round((chartData.values[i] / totalSum) * 100) : 0;
                    legendContainer.innerHTML += `
                        <div class="flex items-center justify-between group cursor-default p-2 rounded-2xl hover:bg-slate-50 transition-all">
                            <div class="flex items-center gap-4">
                                <div class="w-2.5 h-2.5 rounded-full shadow-sm" style="background-color: ${colors[i % colors.length]}"></div>
                                <span class="text-xs font-black text-slate-600 group-hover:text-slate-900 transition-colors tracking-tight">${label}</span>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="text-xs font-black text-slate-800">${chartData.values[i]}</span>
                                <span class="text-[10px] font-black text-slate-300 w-10 text-right italic">${percent}%</span>
                            </div>
                        </div>
                    `;
                });
            } else {
                document.getElementById('chart-legend').innerHTML = '<p class="text-center text-slate-400 text-xs font-bold py-4">Tidak ada data untuk periode ini</p>';
            }

            // --- Revenue Trend Bar Chart ---
            if (trendData && trendData.labels.length > 0) {
                const trendCtx = document.getElementById('trendChart').getContext('2d');
                
                // Create Gradient
                const gradient = trendCtx.createLinearGradient(0, 0, 0, 400);
                gradient.addColorStop(0, '#3b82f6');
                gradient.addColorStop(1, '#60a5fa33');

                new Chart(trendCtx, {
                    type: 'bar',
                    data: {
                        labels: trendData.labels,
                        datasets: [{
                            label: 'Pendapatan',
                            data: trendData.values,
                            backgroundColor: gradient,
                            borderRadius: 12,
                            borderSkipped: false,
                            barThickness: 20,
                            hoverBackgroundColor: '#2563eb'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0f172a',
                                padding: 16,
                                cornerRadius: 16,
                                callbacks: {
                                    label: (context) => 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw)
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { display: true, color: '#f1f5f9', drawBorder: false },
                                ticks: {
                                    font: { size: 10, weight: 'bold' },
                                    color: '#94a3b8',
                                    callback: (value) => 'Rp ' + value.toLocaleString('id-ID').substring(0, 5) + '...'
                                }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { font: { size: 10, weight: 'bold' }, color: '#94a3b8' }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>
