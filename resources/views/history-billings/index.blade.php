<x-app-layout>
    <x-slot:title>History Billing</x-slot:title>

    <div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">History Billing</h2>
            <p class="text-slate-500 text-sm mt-1">Daftar riwayat transaksi tagihan pasien</p>
        </div>
        <div class="flex flex-wrap gap-3">

            <a href="{{ route('history-billings.export', request()->query()) }}"
                class="bg-blue-50 text-blue-600 px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider border border-blue-100 hover:bg-blue-600 hover:text-white transition-all flex items-center gap-2 shadow-sm">
                <i class="fa-solid fa-download"></i>
                Export Excel
            </a>
        </div>
    </div>

    {{-- Filter & Search Section --}}
    <form action="{{ route('history-billings.index') }}" method="GET" class="mb-8">
        <div
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 bg-white p-4 rounded-2xl shadow-sm border border-slate-200/60">
            {{-- Search --}}
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" placeholder="Cari invoice/pasien..."
                    value="{{ request('search') }}"
                    class="w-full h-[55px] pl-12 pr-4 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-slate-100/80 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all text-sm">
            </div>

            {{-- Status --}}
            <div class="relative">
                <i class="fa-solid fa-filter absolute left-5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <select name="status"
                    class="w-full h-[55px] pl-12 pr-10 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-slate-100/80 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all appearance-none text-sm">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Lunas</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan
                    </option>
                </select>
            </div>

            {{-- Start Date --}}
            <div class="relative group">
                <label
                    class="absolute -top-2 left-4 px-1 bg-white text-[10px] font-bold text-slate-400 uppercase tracking-widest z-10 transition-colors group-focus-within:text-blue-500">Mulai</label>
                <i class="fa-solid fa-calendar-day absolute left-5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="date" name="start_date" value="{{ request('start_date') }}"
                    class="w-full h-[55px] pl-12 pr-4 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-slate-100/80 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all text-sm">
            </div>

            {{-- End Date --}}
            <div class="relative group">
                <label
                    class="absolute -top-2 left-4 px-1 bg-white text-[10px] font-bold text-slate-400 uppercase tracking-widest z-10 transition-colors group-focus-within:text-blue-500">Selesai</label>
                <i class="fa-solid fa-calendar-check absolute left-5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="date" name="end_date" value="{{ request('end_date') }}"
                    class="w-full h-[55px] pl-12 pr-4 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-slate-100/80 focus:outline-none focus:ring-2 focus:ring-blue-500/20 transition-all text-sm">
            </div>

            {{-- Submit Button --}}
            <button type="submit"
                class="w-full h-[55px] bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold transition-all shadow-lg shadow-blue-600/20 flex items-center justify-center gap-2">
                <i class="fa-solid fa-magnifying-glass text-sm"></i>
                <span>Cari Data</span>
            </button>
        </div>

        @if (request('search') || request('status') || request('start_date') || request('end_date'))
            <div class="mt-3 flex justify-end">
                <a href="{{ route('history-billings.index') }}"
                    class="text-xs font-bold text-slate-400 hover:text-rose-500 transition-colors flex items-center gap-2 px-2 py-1 hover:bg-rose-50 rounded-lg">
                    <i class="fa-solid fa-rotate-left"></i> Reset Filter
                </a>
            </div>
        @endif
    </form>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-slate-100">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 border-b border-slate-200">
                        <th class="p-4 font-semibold text-sm">No.</th>
                        <th class="p-4 font-semibold text-sm">No. Invoice</th>
                        <th class="p-4 font-semibold text-sm">Pasien</th>
                        <th class="p-4 font-semibold text-sm">Asuransi</th>
                        <th class="p-4 font-semibold text-sm text-right">Total Bayar</th>
                        <th class="p-4 font-semibold text-sm text-center">Status</th>
                        <th class="p-4 font-semibold text-sm">Tanggal</th>
                        <th class="p-4 font-semibold text-sm text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($invoices as $invoice)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-4 font-bold text-slate-400 text-xs">
                                {{ ($invoices->currentPage() - 1) * $invoices->perPage() + $loop->iteration }}
                            </td>
                            <td class="p-4 font-bold text-blue-600">{{ $invoice->invoice_number }}</td>
                            <td class="p-4 text-slate-800 font-medium">{{ $invoice->patient_name }}</td>
                            <td class="p-4 text-slate-600">
                                {{ $insurances->get($invoice->insurance_id)['name'] ?? 'Umum/Mandiri' }}
                            </td>
                            <td class="p-4 text-right font-bold text-slate-900">
                                Rp {{ number_format($invoice->total_after_discount, 0, ',', '.') }}
                            </td>
                            <td class="p-4 text-center">
                                @if ($invoice->status == 'paid')
                                    <span
                                        class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider inline-block">Lunas</span>
                                @elseif($invoice->status == 'pending')
                                    <span
                                        class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider inline-block">Pending</span>
                                @else
                                    <span
                                        class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider inline-block">Batal</span>
                                @endif
                            </td>
                            <td class="p-4 text-slate-500 text-sm">
                                {{ $invoice->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="p-4 text-center">
                                <div class="flex justify-center space-x-2">
                                    <button onclick="showInvoiceDetail('{{ $invoice->id }}')"
                                        class="text-slate-400 hover:text-blue-600 transition p-2" title="Detail">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    @if ($invoice->status != 'paid')
                                        <form action="{{ route('history-billings.mark-as-paid', $invoice->id) }}"
                                            method="POST" class="inline" id="paid-form-{{ $invoice->id }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="button"
                                                onclick="confirmPaid('{{ $invoice->id }}', '{{ $invoice->invoice_number }}')"
                                                class="text-slate-400 hover:text-green-600 transition p-2"
                                                title="Tandai Lunas">
                                                <i class="fa-solid fa-circle-check text-lg"></i>
                                            </button>
                                        </form>

                                        @if ($invoice->status == 'pending')
                                            <form action="{{ route('history-billings.cancel', $invoice->id) }}"
                                                method="POST" class="inline" id="cancel-form-{{ $invoice->id }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="button"
                                                    onclick="confirmCancel('{{ $invoice->id }}', '{{ $invoice->invoice_number }}')"
                                                    class="text-slate-400 hover:text-rose-600 transition p-2"
                                                    title="Batalkan Tagihan">
                                                    <i class="fa-solid fa-circle-xmark text-lg"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('history-billings.edit', $invoice->id) }}"
                                            class="text-slate-400 hover:text-amber-600 transition p-2" title="Edit">
                                            <i class="fa-solid fa-pen-to-square text-lg"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('history-billings.print', $invoice->id) }}" target="_blank"
                                        class="text-slate-400 hover:text-blue-600 transition p-2" title="Cetak">
                                        <i class="fa-solid fa-print text-lg"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-12 text-center">
                                <div class="flex flex-col items-center justify-center text-slate-400">
                                    <i class="fa-solid fa-file-invoice text-4xl mb-4 opacity-20"></i>
                                    <p>Belum ada riwayat transaksi</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($invoices->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $invoices->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Detail -->
    <div id="detail-modal"
        class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm transition-all duration-300">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div
                class="relative bg-white w-full max-w-2xl rounded-[2.5rem] shadow-2xl overflow-hidden border border-slate-100 animate-in fade-in zoom-in duration-200">
                <!-- Modal Header -->
                <div
                    class="px-8 py-8 bg-slate-50/80 border-b border-slate-100 flex justify-between items-center relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-2 h-full bg-blue-600"></div>
                    <div>
                        <h3 class="text-2xl font-black text-slate-800">Detail Invoice</h3>
                        <p id="modal-invoice-number"
                            class="text-xs font-black text-blue-600 mt-1 uppercase tracking-[0.2em]"></p>
                    </div>
                    <button onclick="closeDetailModal()"
                        class="text-slate-300 hover:text-rose-500 transition-all hover:scale-110 active:scale-95 p-2">
                        <i class="fa-solid fa-circle-xmark text-3xl"></i>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-8 md:p-10 space-y-10">
                    <!-- Patient Info Card -->
                    <div class="grid grid-cols-2 gap-10 bg-blue-50/50 p-6 rounded-3xl border border-blue-100/50">
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Nama Pasien
                            </p>
                            <p id="modal-patient-name" class="text-lg font-black text-slate-800"></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Asuransi /
                                Penjamin</p>
                            <p id="modal-insurance-name" class="text-lg font-black text-blue-700"></p>
                        </div>
                    </div>

                    <!-- Procedures Section -->
                    <div>
                        <div class="flex items-center gap-3 mb-5">
                            <div class="h-6 w-1 bg-slate-200 rounded-full"></div>
                            <p class="text-[11px] font-black text-slate-500 uppercase tracking-widest">Daftar Rincian
                                Tindakan</p>
                        </div>
                        <div class="rounded-3xl border border-slate-100 overflow-hidden shadow-sm">
                            <table class="w-full text-sm">
                                <thead class="bg-slate-50/80 text-slate-400">
                                    <tr>
                                        <th
                                            class="px-6 py-4 text-left font-black uppercase text-[10px] tracking-widest">
                                            Tindakan Medis</th>
                                        <th
                                            class="px-6 py-4 text-right font-black uppercase text-[10px] tracking-widest">
                                            Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody id="modal-procedures-body" class="divide-y divide-slate-50">
                                    <!-- Dynamic rows -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Summary Card -->
                    <div
                        class="bg-slate-900 rounded-[2rem] p-8 space-y-5 relative overflow-hidden shadow-xl shadow-slate-900/20">
                        <div
                            class="absolute top-0 right-0 w-40 h-40 bg-blue-500/10 rounded-full -mr-20 -mt-20 blur-3xl">
                        </div>

                        <div class="flex justify-between items-center text-sm relative z-10">
                            <span class="text-slate-400 font-bold uppercase tracking-widest text-[10px]">Subtotal
                                Tagihan</span>
                            <span id="modal-subtotal" class="font-black text-white tracking-wide"></span>
                        </div>
                        <div class="flex justify-between items-center text-sm relative z-10">
                            <div class="flex items-center gap-2">
                                <span
                                    class="text-slate-400 font-bold uppercase tracking-widest text-[10px]">Diskon</span>
                                <span id="modal-voucher-badge"
                                    class="hidden text-[9px] font-black text-rose-400 border border-rose-400/30 px-2 py-0.5 rounded-full uppercase"></span>
                            </div>
                            <span id="modal-discount" class="font-black text-rose-400 tracking-wide"></span>
                        </div>
                        <div class="h-px bg-white/10 my-2 relative z-10"></div>
                        <div class="flex justify-between items-center relative z-10">
                            <span class="font-black text-white uppercase text-xs tracking-[0.2em]">Total
                                Pembayaran</span>
                            <span id="modal-total" class="text-3xl font-black text-blue-400"></span>
                        </div>
                    </div>

                    <!-- Modal Actions -->
                    <div id="modal-actions-container" class="flex gap-4 pt-2">
                        <button id="modal-btn-paid" onclick="triggerPaidFromModal()"
                            class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white py-4 rounded-2xl font-bold transition-all shadow-lg shadow-emerald-600/20 flex items-center justify-center gap-2 group">
                            <i class="fa-solid fa-circle-check group-hover:scale-110 transition-transform"></i>
                            <span>Tandai Lunas</span>
                        </button>
                        <button id="modal-btn-cancel" onclick="triggerCancelFromModal()"
                            class="flex-1 bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 py-4 rounded-2xl font-bold transition-all flex items-center justify-center gap-2 group">
                            <i class="fa-solid fa-circle-xmark group-hover:scale-110 transition-transform"></i>
                            <span>Batalkan Tagihan</span>
                        </button>
                    </div>
                    <div class="pt-2">
                        <a id="modal-btn-print" href="#" target="_blank"
                            class="w-full bg-slate-900 hover:bg-slate-800 text-white py-4 rounded-2xl font-bold transition-all shadow-lg shadow-slate-900/20 flex items-center justify-center gap-2 group">
                            <i class="fa-solid fa-print group-hover:scale-110 transition-transform"></i>
                            <span>Cetak Invoice Lengkap (PDF)</span>
                        </a>
                    </div>
                </div>

                <!-- Footer Info -->
                <div class="px-10 py-6 bg-slate-50 text-center border-t border-slate-100">
                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-[0.3em]">Dokumen ini dihasilkan
                        secara
                        otomatis oleh sistem kasir RS Delta Surya</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Hidden Action Forms for Modal --}}
    <form id="modal-paid-form" method="POST" class="hidden">
        @csrf
        @method('PATCH')
    </form>
    <form id="modal-cancel-form" method="POST" class="hidden">
        @csrf
        @method('PATCH')
    </form>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 3000,
                    customClass: {
                        popup: 'rounded-3xl'
                    }
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: '{{ session('error') }}',
                    showConfirmButton: true,
                    confirmButtonColor: '#ef4444',
                    customClass: {
                        popup: 'rounded-3xl',
                        confirmButton: 'rounded-xl px-5 py-2.5 text-sm font-bold'
                    }
                });
            @endif
        });

        const detailModal = document.getElementById('detail-modal');
        let currentInvoiceId = null;
        let currentInvoiceNumber = null;

        async function showInvoiceDetail(id) {
            try {
                const response = await fetch(`/history-billings/${id}`);
                const data = await response.json();

                currentInvoiceId = data.id;
                currentInvoiceNumber = data.invoice_number;

                // Populate Data
                document.getElementById('modal-invoice-number').innerText = '#' + data.invoice_number;
                document.getElementById('modal-patient-name').innerText = data.patient_name;
                document.getElementById('modal-insurance-name').innerText = data.insurance_name;

                // Formatter
                const formatRupiah = (num) => 'Rp ' + new Intl.NumberFormat('id-ID').format(num);

                // Procedures
                const body = document.getElementById('modal-procedures-body');
                body.innerHTML = '';
                data.details.forEach(item => {
                    body.innerHTML += `
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-5">
                                <p class="font-bold text-slate-800">${item.procedure_name}</p>
                                <p class="text-[10px] text-slate-400 font-bold uppercase mt-0.5 tracking-tighter">ID: ${item.procedure_id}</p>
                            </td>
                            <td class="px-6 py-5 text-right font-black text-slate-700">
                                ${formatRupiah(item.price)}
                            </td>
                        </tr>
                    `;
                });

                // Summary
                document.getElementById('modal-subtotal').innerText = formatRupiah(data.total_before_discount);
                document.getElementById('modal-discount').innerText = '- ' + formatRupiah(data.discount_amount);
                document.getElementById('modal-total').innerText = formatRupiah(data.total_after_discount);

                // Voucher Badge
                const badge = document.getElementById('modal-voucher-badge');
                if (data.voucher_name) {
                    badge.innerText = data.voucher_name;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }

                // Action Buttons Visibility
                const actionsContainer = document.getElementById('modal-actions-container');
                const btnPaid = document.getElementById('modal-btn-paid');
                const btnCancel = document.getElementById('modal-btn-cancel');

                if (data.status === 'paid') {
                    actionsContainer.classList.add('hidden');
                } else {
                    actionsContainer.classList.remove('hidden');
                    // Show cancel only if pending
                    if (data.status === 'pending') {
                        btnCancel.classList.remove('hidden');
                    } else {
                        btnCancel.classList.add('hidden');
                    }
                }

                // Update Print Link
                document.getElementById('modal-btn-print').href = `/history-billings/${data.id}/print`;

                // Show Modal
                detailModal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            } catch (error) {
                console.error('Error fetching detail:', error);
                Swal.fire('Error', 'Gagal mengambil data detail invoice.', 'error');
            }
        }

        function triggerPaidFromModal() {
            confirmPaid(currentInvoiceId, currentInvoiceNumber, true);
        }

        function triggerCancelFromModal() {
            confirmCancel(currentInvoiceId, currentInvoiceNumber, true);
        }

        function closeDetailModal() {
            detailModal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Close on escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeDetailModal();
        });

        // Close on backdrop click
        detailModal.addEventListener('click', (e) => {
            if (e.target === detailModal) closeDetailModal();
        });

        function confirmPaid(id, number, isFromModal = false) {
            Swal.fire({
                title: 'Tandai Lunas?',
                text: "Invoice #" + number + " akan ditandai sebagai LUNAS.",
                icon: 'success',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Lunas!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-3xl',
                    confirmButton: 'rounded-xl px-5 py-2.5 text-sm font-bold',
                    cancelButton: 'rounded-xl px-5 py-2.5 text-sm font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    if (isFromModal) {
                        const form = document.getElementById('modal-paid-form');
                        form.action = `/history-billings/${id}/mark-as-paid`;
                        form.submit();
                    } else {
                        document.getElementById('paid-form-' + id).submit();
                    }
                }
            })
        }

        function confirmCancel(id, number, isFromModal = false) {
            Swal.fire({
                title: 'Batalkan Tagihan?',
                text: "Invoice #" + number + " akan dibatalkan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Batalkan!',
                cancelButtonText: 'Kembali',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-3xl',
                    confirmButton: 'rounded-xl px-5 py-2.5 text-sm font-bold',
                    cancelButton: 'rounded-xl px-5 py-2.5 text-sm font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    if (isFromModal) {
                        const form = document.getElementById('modal-cancel-form');
                        form.action = `/history-billings/${id}/cancel`;
                        form.submit();
                    } else {
                        document.getElementById('cancel-form-' + id).submit();
                    }
                }
            })
        }
    </script>
</x-app-layout>
