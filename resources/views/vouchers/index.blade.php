<x-app-layout>
    <x-slot:title>Manajemen Voucher</x-slot>

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Manajemen Voucher</h2>
            <p class="text-slate-500 text-sm mt-1">Daftar voucher diskon asuransi yang tersedia</p>
        </div>
        <a href="{{ route('vouchers.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-sm transition-colors flex items-center space-x-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Voucher</span>
        </a>
    </div>

    {{-- Premium Filter & Search Section --}}
    <div class="">
        <form action="{{ route('vouchers.index') }}" method="GET" class="flex flex-row items-center gap-4">
            <div class="w-full bg-white p-4 rounded-2xl shadow-sm border  border-slate-200/60 mb-8">
                <input type="text" name="search" id="search" placeholder="Cari nama voucher atau promo..."
                    value="{{ request('search') }}"
                    class="w-full h-[60px] pl-14 pr-4 
                    
                   rounded-xl border border-gray-400  bg-slate-50/50 ">

            </div>
            <div class="w-full bg-white p-4 rounded-2xl shadow-sm border border-gray-200 border-slate-200/60 mb-8">
                <select name="insurance_id" onchange="this.form.submit()"
                    class="w-full h-[60px] pl-14 pr-10 rounded-xl border bg-slate-50/50 hover:bg-slate-100/80">
                    <option value="">Semua Asuransi</option>
                    @foreach ($insurances as $id => $insurance)
                        <option value="{{ $id }}" {{ request('insurance_id') == $id ? 'selected' : '' }}>
                            {{ $insurance['name'] }}
                        </option>
                    @endforeach
                </select>

            </div>
        </form>
    </div>


    <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-slate-100">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 border-b border-slate-200">
                        <th class="p-4 font-semibold text-sm">Nama Voucher</th>
                        <th class="p-4 font-semibold text-sm">Asuransi</th>
                        <th class="p-4 font-semibold text-sm">Tipe</th>
                        <th class="p-4 font-semibold text-sm">Nilai</th>
                        <th class="p-4 font-semibold text-sm">Max Diskon</th>
                        <th class="p-4 font-semibold text-sm">Masa Berlaku</th>
                        <th class="p-4 font-semibold text-sm text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($vouchers as $voucher)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-4 text-slate-800 font-medium">{{ $voucher->name }}</td>
                            <td class="p-4 text-slate-600">
                                {{ $insurances->get($voucher->insurance_id)['name'] ?? $voucher->insurance_id }}
                            </td>
                            <td class="p-4 text-slate-600">
                                @if ($voucher->type == 'percentage')
                                    <span
                                        class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs font-semibold">Persentase</span>
                                @else
                                    <span
                                        class="bg-success-100 text-success-700 px-2 py-1 rounded text-xs font-semibold">Nominal
                                        Fixed</span>
                                @endif
                            </td>
                            <td class="p-4 text-slate-800 font-semibold">
                                @if ($voucher->type == 'percentage')
                                    {{ number_format($voucher->value, 0, ',', '.') }}%
                                @else
                                    Rp {{ number_format($voucher->value, 0, ',', '.') }}
                                @endif
                            </td>
                            <td class="p-4 text-slate-600">
                                {{ $voucher->max_discount ? 'Rp ' . number_format($voucher->max_discount, 0, ',', '.') : '-' }}
                            </td>
                            <td class="p-4 text-slate-600 text-sm">
                                {{ $voucher->start_date ? \Carbon\Carbon::parse($voucher->start_date)->format('d/m/Y') : '-' }}
                                -
                                {{ $voucher->end_date ? \Carbon\Carbon::parse($voucher->end_date)->format('d/m/Y') : '-' }}
                            </td>
                            <td class="p-4 text-center space-x-2 flex justify-center items-center">
                                <a href="{{ route('vouchers.edit', $voucher->id) }}"
                                    class="text-blue-500 hover:text-blue-700 transition" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('vouchers.destroy', $voucher->id) }}" method="POST"
                                    class="inline-block m-0 p-0 delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="text-red-500 hover:text-red-700 transition btn-delete"
                                        title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-500">
                                Belum ada data voucher.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($vouchers->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $vouchers->links() }}
            </div>
        @endif
    </div>

    <!-- SweetAlert2 (Bundled via NPM) -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Notifikasi Sukses
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 2000
                });
            @endif

            // Konfirmasi Hapus
            const deleteButtons = document.querySelectorAll('.btn-delete');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const form = this.closest('.delete-form');

                    Swal.fire({
                        title: 'Hapus Voucher?',
                        text: "Data voucher yang dihapus tidak dapat dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
</x-app-layout>
