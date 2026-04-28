<x-app-layout>
    <x-slot:title>Edit Voucher</x-slot>

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Edit Voucher</h2>
            <p class="text-slate-500 text-sm mt-1">Ubah detail voucher diskon asuransi</p>
        </div>
        <a href="{{ route('vouchers.index') }}"
            class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-lg shadow-sm transition-colors flex items-center space-x-2">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden">
        <form action="{{ route('vouchers.update', $voucher->id) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama Voucher -->
                <div class="col-span-1 md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Voucher <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $voucher->name) }}"
                        required
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all @error('name') border-red-500 @enderror"
                        placeholder="Contoh: Diskon Kemerdekaan">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Asuransi -->
                <div class="col-span-1 md:col-span-2">
                    <label for="insurance_id" class="block text-sm font-medium text-slate-700 mb-1">Pilih Asuransi <span
                            class="text-red-500">*</span></label>
                    <select name="insurance_id" id="insurance_id" required
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all @error('insurance_id') border-red-500 @enderror">
                        <option value="">-- Pilih Asuransi --</option>
                        @foreach ($insurances as $insurance)
                            <option value="{{ $insurance['id'] }}"
                                {{ old('insurance_id', $voucher->insurance_id) == $insurance['id'] ? 'selected' : '' }}>
                                {{ $insurance['name'] }}
                            </option>
                        @endforeach
                    </select>
                    @error('insurance_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tipe Diskon -->
                <div>
                    <label for="type" class="block text-sm font-medium text-slate-700 mb-1">Tipe Diskon <span
                            class="text-red-500">*</span></label>
                    <select name="type" id="type" required
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all @error('type') border-red-500 @enderror">
                        <option value="percentage" {{ old('type', $voucher->type) == 'percentage' ? 'selected' : '' }}>
                            Persentase (%)
                        </option>
                        <option value="fixed" {{ old('type', $voucher->type) == 'fixed' ? 'selected' : '' }}>Nominal
                            Fixed (Rp)
                        </option>
                    </select>
                    @error('type')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nilai Diskon -->
                <div>
                    <label for="value_display" class="block text-sm font-medium text-slate-700 mb-1">Nilai Diskon <span
                            class="text-red-500">*</span></label>
                    <input type="hidden" name="value" id="value_hidden"
                        value="{{ old('value', (int) $voucher->value) }}">
                    <input type="text" id="value_display" value="{{ old('value', (int) $voucher->value) }}" required
                        inputmode="numeric"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all @error('value') border-red-500 @enderror"
                        placeholder="Contoh: 10 atau 15000">
                    @error('value')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Max Diskon -->
                <div id="max_discount_container">
                    <label for="max_discount_display" class="block text-sm font-medium text-slate-700 mb-1">Maksimal
                        Diskon
                        (Opsional)</label>
                    <input type="hidden" name="max_discount" id="max_discount_hidden"
                        value="{{ old('max_discount', (int) $voucher->max_discount) }}">
                    <input type="text" id="max_discount_display"
                        value="{{ old('max_discount', (int) $voucher->max_discount) }}" inputmode="numeric"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all @error('max_discount') border-red-500 @enderror"
                        placeholder="Khusus tipe persentase. Cth: 35.000">
                    <p class="text-xs text-slate-500 mt-1">Biarkan kosong jika tidak ada batas diskon.</p>
                    @error('max_discount')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Mulai -->
                <div>
                    <label for="start_date" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Mulai
                        (Opsional)</label>
                    <input type="date" name="start_date" id="start_date"
                        value="{{ old('start_date', $voucher->start_date) }}"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all @error('start_date') border-red-500 @enderror">
                    @error('start_date')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Berakhir -->
                <div>
                    <label for="end_date" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Berakhir
                        (Opsional)</label>
                    <input type="date" name="end_date" id="end_date"
                        value="{{ old('end_date', $voucher->end_date) }}"
                        class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all @error('end_date') border-red-500 @enderror">
                    @error('end_date')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-3">
                <a href="{{ route('vouchers.index') }}"
                    class="px-5 py-2 border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 transition-colors">
                    Kembali
                </a>
                <button type="submit"
                    class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-sm transition-colors flex items-center space-x-2">
                    <i class="fa-solid fa-save"></i>
                    <span>Perbarui Voucher</span>
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const typeSelect = document.getElementById('type');
            const maxDiscountContainer = document.getElementById('max_discount_container');
            const maxDiscountDisplay = document.getElementById('max_discount_display');
            const maxDiscountHidden = document.getElementById('max_discount_hidden');
            const valueDisplay = document.getElementById('value_display');
            const valueHidden = document.getElementById('value_hidden');

            function formatRupiah(angka) {
                if (!angka) return '';
                let number_string = angka.toString().replace(/[^,\d]/g, ''),
                    split = number_string.split(','),
                    sisa = split[0].length % 3,
                    rupiah = split[0].substr(0, sisa),
                    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                if (ribuan) {
                    let separator = sisa ? '.' : '';
                    rupiah += separator + ribuan.join('.');
                }

                rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                return rupiah;
            }

            valueDisplay.addEventListener('input', function(e) {
                if (typeSelect.value === 'fixed') {
                    this.value = formatRupiah(this.value);
                    valueHidden.value = this.value.replace(/\./g, '');
                } else {
                    this.value = this.value.replace(/[^0-9.]/g, '');
                    valueHidden.value = this.value;
                }
            });

            maxDiscountDisplay.addEventListener('input', function(e) {
                this.value = formatRupiah(this.value);
                maxDiscountHidden.value = this.value.replace(/\./g, '');
            });

            function toggleMaxDiscount() {
                let currentRawVal = valueHidden.value;

                if (typeSelect.value === 'percentage') {
                    maxDiscountContainer.style.display = 'block';
                    valueDisplay.placeholder = 'Contoh: 10 (Artinya 10%)';
                    if (currentRawVal) valueDisplay.value = currentRawVal;
                } else {
                    maxDiscountContainer.style.display = 'none';
                    maxDiscountDisplay.value = ''; // Kosongkan nilai saat disembunyikan
                    maxDiscountHidden.value = '';
                    valueDisplay.placeholder = 'Contoh: 15.000 (Dalam Rupiah)';
                    if (currentRawVal) valueDisplay.value = formatRupiah(currentRawVal);
                }
            }

            // Jalankan saat halaman pertama kali dimuat
            toggleMaxDiscount();
            if (valueHidden.value) valueDisplay.dispatchEvent(new Event('input'));
            if (maxDiscountHidden.value) maxDiscountDisplay.dispatchEvent(new Event('input'));

            // Jalankan saat tipe diskon diubah
            typeSelect.addEventListener('change', function() {
                toggleMaxDiscount();
                valueDisplay.dispatchEvent(new Event('input'));
            });
        });
    </script>
</x-app-layout>
