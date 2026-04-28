<x-app-layout>
    <x-slot:title>Log Aktivitas</x-slot>

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Log Aktivitas</h2>
            <p class="text-slate-500 text-sm mt-1">Rekaman riwayat aktivitas sistem oleh pengguna</p>
        </div>
    </div>

    {{-- Filter Section --}}
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/60 mb-8">
        <form action="{{ route('logs.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Cari</label>
                <input type="text" name="search" placeholder="Cari user, aksi, atau deskripsi..."
                    value="{{ request('search') }}"
                    class="w-full h-[45px] px-4 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-slate-50/50">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Modul</label>
                <select name="module" onchange="this.form.submit()"
                    class="w-full h-[45px] px-4 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-slate-50/50">
                    <option value="">Semua Modul</option>
                    @foreach ($modules as $module)
                        <option value="{{ $module }}" {{ request('module') == $module ? 'selected' : '' }}>
                            {{ ucfirst($module) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal</label>
                <input type="date" name="date" value="{{ request('date') }}" onchange="this.form.submit()"
                    class="w-full h-[45px] px-4 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-slate-50/50">
            </div>
            <div class="flex items-end">
                <button type="submit"
                    class="w-full h-[45px] bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition-colors flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Filter</span>
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-slate-200">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 border-b border-slate-200">
                        <th class="p-4 font-semibold text-sm">Waktu</th>
                        <th class="p-4 font-semibold text-sm">User</th>
                        <th class="p-4 font-semibold text-sm">Modul</th>
                        <th class="p-4 font-semibold text-sm">Aksi</th>
                        <th class="p-4 font-semibold text-sm">Deskripsi</th>
                        <th class="p-4 font-semibold text-sm">IP</th>
                        <th class="p-4 font-semibold text-sm">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-4 text-slate-600 text-sm whitespace-nowrap">
                                {{ $log->created_at->format('d/m/Y H:i:s') }}
                            </td>
                            <td class="p-4">
                                <span class="font-medium text-slate-800">{{ $log->username }}</span>
                            </td>
                            <td class="p-4 text-slate-600">
                                <span
                                    class="px-2 py-1 rounded-md text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ strtoupper($log->module) }}
                                </span>
                            </td>
                            <td class="p-4">
                                @php
                                    $actionColor = match (strtolower($log->action)) {
                                        'create',
                                        'store',
                                        'generate'
                                            => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                        'update',
                                        'edit',
                                        'mark-as-paid'
                                            => 'bg-amber-100 text-amber-700 border-amber-200',
                                        'delete', 'destroy', 'cancel' => 'bg-rose-100 text-rose-700 border-rose-200',
                                        'export', 'print' => 'bg-blue-100 text-blue-700 border-blue-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                                    };
                                @endphp
                                <span class="px-2 py-1 rounded-md text-xs font-bold border {{ $actionColor }}">
                                    {{ strtoupper($log->action) }}
                                </span>
                            </td>
                            <td class="p-4 text-slate-600 text-sm max-w-xs truncate" title="{{ $log->description }}">
                                {{ $log->description }}
                            </td>
                            <td class="p-4 text-slate-500 text-xs font-mono">
                                {{ $log->ip_address }}
                            </td>
                            <td class="p-4">
                                <button type="button" onclick="showLogDetail({{ $log->id }})"
                                    class="text-blue-600 hover:text-blue-800 transition-colors font-medium text-sm flex items-center space-x-1">
                                    <i class="fa-solid fa-eye"></i>
                                    <span>Detail</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-500">
                                Belum ada riwayat aktivitas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

    <!-- Detail Modal -->
    <div id="logModal" class="fixed inset-0 z-[9999] hidden" role="dialog" aria-modal="true">
        <!-- Background overlay -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeLogModal()"></div>

        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <!-- Modal panel -->
                <div
                    class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-4xl border border-slate-200">
                    <div
                        class="bg-white px-6 py-4 border-b border-slate-100 flex justify-between items-center sticky top-0 z-20">
                        <h3 class="text-lg font-bold text-slate-800" id="modal-title">Detail Aktivitas</h3>
                        <button onclick="closeLogModal()"
                            class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition-all">
                            <i class="fa-solid fa-xmark text-xl"></i>
                        </button>
                    </div>

                    <div class="px-6 py-6 bg-white">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div class="space-y-4">
                                <div>
                                    <label
                                        class="text-[10px] uppercase tracking-wider font-bold text-slate-400">Pengguna</label>
                                    <p id="logUser" class="text-slate-800 font-semibold text-lg"></p>
                                </div>
                                <div>
                                    <label class="text-[10px] uppercase tracking-wider font-bold text-slate-400">Waktu
                                        Kejadian</label>
                                    <p id="logTime" class="text-slate-600 flex items-center">
                                        <i class="fa-regular fa-clock mr-2 text-blue-500"></i>
                                        <span id="logTimeVal"></span>
                                    </p>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div>
                                    <label class="text-[10px] uppercase tracking-wider font-bold text-slate-400">Modul /
                                        Aksi</label>
                                    <div class="flex items-center space-x-2 mt-1">
                                        <span id="logModule"
                                            class="px-2 py-1 rounded text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200"></span>
                                        <span id="logAction"
                                            class="px-2 py-1 rounded text-[10px] font-bold border"></span>
                                    </div>
                                </div>
                                <div>
                                    <label
                                        class="text-[10px] uppercase tracking-wider font-bold text-slate-400">Metadata
                                        (IP & Agent)</label>
                                    <p id="logMeta"
                                        class="text-slate-500 text-xs font-mono bg-slate-50 p-2 rounded border border-slate-100 break-all">
                                    </p>
                                </div>
                            </div>
                            <div class="md:col-span-2">
                                <label class="text-[10px] uppercase tracking-wider font-bold text-slate-400">Deskripsi
                                    Aktivitas</label>
                                <p id="logDesc"
                                    class="text-slate-700 bg-blue-50/50 p-4 rounded-xl border border-blue-100 mt-1 text-sm leading-relaxed">
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="text-sm font-bold text-rose-600 mb-2 flex items-center space-x-2">
                                    <div class="w-2 h-2 rounded-full bg-rose-500"></div>
                                    <span>Data Lama (Old Data)</span>
                                </label>
                                <div
                                    class="bg-slate-900 rounded-xl p-4 overflow-x-auto border border-slate-800 shadow-inner max-h-[300px]">
                                    <pre id="oldData" class="text-rose-300 text-xs font-mono"></pre>
                                </div>
                            </div>
                            <div>
                                <label class="text-sm font-bold text-emerald-600 mb-2 flex items-center space-x-2">
                                    <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                                    <span>Data Baru (New Data)</span>
                                </label>
                                <div
                                    class="bg-slate-900 rounded-xl p-4 overflow-x-auto border border-slate-800 shadow-inner max-h-[300px]">
                                    <pre id="newData" class="text-emerald-300 text-xs font-mono"></pre>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-50 px-6 py-4 flex justify-end border-t border-slate-100 sticky bottom-0 z-20">
                        <button type="button" onclick="closeLogModal()"
                            class="px-6 py-2 bg-white border border-slate-300 rounded-lg text-slate-700 text-sm font-bold hover:bg-slate-50 hover:border-slate-400 transition-all shadow-sm">
                            Tutup Detail
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showLogDetail(id) {
            console.log('Showing log detail for ID:', id);
            const modal = document.getElementById('logModal');
            if (!modal) {
                console.error('Modal element not found!');
                return;
            }

            // Show loading state or clear previous
            document.getElementById('oldData').textContent = 'Loading...';
            document.getElementById('newData').textContent = 'Loading...';

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            fetch(`/logs/${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('logUser').textContent = data.username;
                    document.getElementById('logTimeVal').textContent = new Date(data.created_at).toLocaleString(
                        'id-ID');
                    document.getElementById('logModule').textContent = data.module.toUpperCase();
                    document.getElementById('logDesc').textContent = data.description;
                    document.getElementById('logMeta').textContent = `${data.ip_address} | ${data.user_agent}`;

                    const actionEl = document.getElementById('logAction');
                    actionEl.textContent = data.action.toUpperCase();

                    // Set action color
                    const action = data.action.toLowerCase();
                    actionEl.className = 'px-2 py-0.5 rounded text-[10px] font-bold border';
                    if (['create', 'store', 'generate'].includes(action)) {
                        actionEl.classList.add('bg-emerald-100', 'text-emerald-700', 'border-emerald-200');
                    } else if (['update', 'edit', 'mark-as-paid'].includes(action)) {
                        actionEl.classList.add('bg-amber-100', 'text-amber-700', 'border-amber-200');
                    } else if (['delete', 'destroy', 'cancel'].includes(action)) {
                        actionEl.classList.add('bg-rose-100', 'text-rose-700', 'border-rose-200');
                    } else {
                        actionEl.classList.add('bg-blue-100', 'text-blue-700', 'border-blue-200');
                    }

                    // Handle JSON data
                    try {
                        const oldVal = data.old_values ? JSON.parse(data.old_values) : null;
                        document.getElementById('oldData').textContent = oldVal ? JSON.stringify(oldVal, null, 4) :
                            'Tidak ada data lama';
                    } catch (e) {
                        document.getElementById('oldData').textContent = data.old_values || 'Tidak ada data lama';
                    }

                    try {
                        const newVal = data.new_values ? JSON.parse(data.new_values) : null;
                        document.getElementById('newData').textContent = newVal ? JSON.stringify(newVal, null, 4) :
                            'Tidak ada data baru';
                    } catch (e) {
                        document.getElementById('newData').textContent = data.new_values || 'Tidak ada data baru';
                    }
                })
                .catch(error => {
                    console.error('Error fetching log detail:', error);
                    closeLogModal();
                    Swal.fire('Error', 'Gagal memuat detail log', 'error');
                });
        }

        function closeLogModal() {
            const modal = document.getElementById('logModal');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Close on ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeLogModal();
            }
        });
    </script>
</x-app-layout>
