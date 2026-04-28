<x-app-layout>
    <x-slot:title>Edit Tagihan #{{ $invoice->invoice_number }}</x-slot>

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Edit Tagihan</h2>
            <p class="text-slate-500 text-sm mt-1">Nomor Invoice: <span class="font-bold text-blue-600">#{{ $invoice->invoice_number }}</span></p>
        </div>
        <a href="{{ route('history-billings.index') }}" class="text-slate-500 hover:text-slate-800 font-bold text-sm flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if ($errors->any() || session('error'))
        <div class="bg-danger-100 border border-danger-200 text-danger-800 px-4 py-3 rounded-xl relative mb-6 shadow-sm">
            <div class="flex items-center gap-3 mb-1">
                <i class="fa-solid fa-circle-exclamation text-danger-500"></i>
                <span class="font-bold text-sm">Terjadi Kesalahan:</span>
            </div>
            <ul class="list-disc list-inside text-xs opacity-90 ml-7">
                @if(session('error'))
                    <li>{{ session('error') }}</li>
                @endif
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('history-billings.update', $invoice->id) }}" method="POST" id="billingForm">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Form Section --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Data Pasien --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                    <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-user-injured text-blue-600"></i>
                        Informasi Pasien & Asuransi
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Pasien</label>
                            <input type="text" name="patient_name" required value="{{ old('patient_name', $invoice->patient_name) }}" placeholder="Masukkan nama pasien..."
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Asuransi</label>
                            <select name="insurance_id" id="insurance_id" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-sm appearance-none bg-white">
                                <option value="">-- Pilih Asuransi --</option>
                                @foreach ($insurances as $insurance)
                                    <option value="{{ $insurance['id'] }}" {{ old('insurance_id', $invoice->insurance_id) == $insurance['id'] ? 'selected' : '' }}>
                                        {{ $insurance['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Daftar Tindakan --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 mt-2 mb-2">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                            <i class="fa-solid fa-stethoscope text-blue-600"></i>
                            Daftar Tindakan
                        </h3>
                        <button type="button" onclick="addProcedureRow()"
                            class="bg-blue-50 text-blue-600 hover:bg-blue-100 px-4 py-2 rounded-lg text-sm font-bold transition-all flex items-center gap-2">
                            <i class="fa-solid fa-plus text-xs"></i>
                            Tambah Tindakan
                        </button>
                    </div>

                    <div id="procedures-container" class="space-y-4">
                        {{-- Row Template will be inserted here --}}
                    </div>

                    {{-- Empty State for Procedures --}}
                    <div id="procedures-empty"
                        class="hidden text-center py-12 px-6 border-2 border-dashed border-slate-100 rounded-3xl bg-slate-50/30">
                        <div class="w-16 h-16 bg-white rounded-2xl shadow-sm border border-slate-100 flex items-center justify-center mx-auto mb-4 text-slate-300">
                            <i class="fa-solid fa-notes-medical text-2xl"></i>
                        </div>
                        <p class="text-slate-400 text-sm font-medium">Belum ada tindakan yang ditambahkan</p>
                        <p class="text-slate-300 text-[10px] uppercase tracking-wider mt-1">Klik tombol di atas untuk menambah</p>
                    </div>
                </div>

                {{-- Voucher --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                    <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-ticket text-blue-600"></i>
                        Voucher Diskon (Opsional)
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <select name="voucher_id" id="voucher_id" disabled
                                class="select-voucher w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-sm appearance-none bg-white disabled:bg-slate-50 disabled:text-slate-400">
                                <option value="">-- Pilih Voucher --</option>
                                @foreach ($vouchers as $voucher)
                                    <option value="{{ $voucher->id }}" data-insurance="{{ $voucher->insurance_id }}"
                                        data-type="{{ $voucher->type }}" data-value="{{ $voucher->value }}"
                                        data-max="{{ $voucher->max_discount }}"
                                        {{ old('voucher_id', $invoice->voucher_id) == $voucher->id ? 'selected' : '' }}>
                                        {{ $voucher->name }}
                                        ({{ $voucher->type == 'percentage' ? $voucher->value . '%' : 'Rp ' . number_format($voucher->value, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Summary Section --}}
            <div class="lg:col-span-1">
                <div class="bg-slate-900 p-8 rounded-3xl shadow-2xl sticky top-8 border border-slate-800 overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-full -mr-16 -mt-16 blur-2xl"></div>
                    
                    <h3 class="text-xl font-bold mb-8 flex items-center gap-3 text-white relative z-10">
                        <i class="fa-solid fa-file-invoice-dollar text-blue-400"></i>
                        Ringkasan Tagihan
                    </h3>

                    <div class="space-y-5 mb-8 relative z-10">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-slate-400">Subtotal</span>
                            <span id="display-subtotal" class="font-bold text-white tracking-wide">Rp {{ number_format($invoice->total_before_discount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-slate-400">Diskon Voucher</span>
                            <span id="display-discount" class="font-bold text-rose-400 tracking-wide">- Rp {{ number_format($invoice->discount_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="h-px bg-slate-800/50 my-4"></div>
                        <div class="flex flex-col gap-1">
                            <span class="text-xs font-bold text-slate-500 uppercase tracking-widest">Total Bayar</span>
                            <span id="display-total" class="text-4xl font-black text-blue-400 drop-shadow-sm">Rp {{ number_format($invoice->total_after_discount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <input type="hidden" name="total_before_discount" id="input-subtotal" value="{{ $invoice->total_before_discount }}">
                    <input type="hidden" name="discount_amount" id="input-discount" value="{{ $invoice->discount_amount }}">
                    <input type="hidden" name="total_after_discount" id="input-total" value="{{ $invoice->total_after_discount }}">

                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-500 text-white py-5 rounded-2xl font-black transition-all shadow-lg shadow-blue-600/20 active:scale-[0.98] flex items-center justify-center gap-3 group relative z-10 overflow-hidden">
                        <span class="absolute inset-0 bg-white/10 translate-y-full group-hover:translate-y-0 transition-transform duration-300"></span>
                        <i class="fa-solid fa-save text-lg"></i>
                        <span class="relative">Perbarui Tagihan</span>
                    </button>

                    <div class="mt-6 pt-6 border-t border-slate-800/50 text-center relative z-10">
                        <p class="text-[10px] text-slate-500 uppercase tracking-[0.2em] font-bold">
                            RS Delta Surya • Kasir Utama
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </form>

    {{-- Procedure Row Template (Hidden) --}}
    <template id="procedure-row-template">
        <div
            class="procedure-row group bg-white p-5 rounded-3xl border border-slate-100 hover:border-blue-300 hover:shadow-xl hover:shadow-blue-500/5 transition-all duration-300 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1 h-full bg-blue-500 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
                <div class="md:col-span-5">
                    <label
                        class="block text-[10px] font-bold text-slate-400 uppercase mb-2 tracking-widest">Tindakan</label>
                    <div class="relative">
                        <select name="details[{INDEX}][procedure_id]" onchange="loadPrices(this)" required
                            class="procedure-select w-full px-4 py-3.5 rounded-2xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-sm appearance-none bg-slate-50/50">
                            <option value="">-- Pilih Tindakan --</option>
                            @foreach ($procedures as $p)
                                <option value="{{ $p['id'] }}">{{ $p['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="md:col-span-4">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 tracking-widest">Harga (Price Tier)</label>
                    <div class="relative">
                        <select name="details[{INDEX}][procedure_price_id]" onchange="calculateAll()" required disabled
                            class="price-select w-full px-4 py-3.5 rounded-2xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-sm appearance-none bg-slate-50/50 disabled:opacity-50">
                            <option value="">-- Pilih Harga --</option>
                        </select>
                    </div>
                </div>
                <div class="md:col-span-2 text-right">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 tracking-widest">Subtotal</label>
                    <div class="text-base font-black text-slate-900 price-display py-2">Rp 0</div>
                    <input type="hidden" name="details[{INDEX}][price]" class="price-input" value="0">
                </div>
                <div class="md:col-span-1 text-center">
                    <button type="button" onclick="removeProcedureRow(this)"
                        class="text-slate-300 hover:text-rose-500 transition-all h-12 w-12 flex items-center justify-center rounded-2xl hover:bg-rose-50 border border-transparent hover:border-rose-100 shadow-sm hover:shadow-md">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </div>
            </div>
        </div>
    </template>

    <script>
        let procedureIndex = 0;
        const initialDetails = @json($invoice->details);

        window.onload = async () => {
            // Trigger insurance change
            document.getElementById('insurance_id').dispatchEvent(new Event('change'));
            
            // Populate initial details
            if (initialDetails.length > 0) {
                for (const detail of initialDetails) {
                    await addProcedureRowWithData(detail);
                }
            } else {
                addProcedureRow();
            }

            // Restore voucher if it exists
            const voucherId = "{{ old('voucher_id', $invoice->voucher_id) }}";
            if (voucherId) {
                const voucherSelect = document.getElementById('voucher_id');
                voucherSelect.value = voucherId;
            }
            
            calculateAll();
        };

        async function addProcedureRowWithData(data) {
            addProcedureRow();
            const currentRowIndex = procedureIndex - 1;
            const rows = document.querySelectorAll('.procedure-row');
            const row = rows[rows.length - 1];
            
            const procedureSelect = row.querySelector('.procedure-select');
            procedureSelect.value = data.procedure_id;
            
            await loadPrices(procedureSelect);
            
            const priceSelect = row.querySelector('.price-select');
            priceSelect.value = data.procedure_price_id;
            
            calculateAll();
        }

        function addProcedureRow() {
            document.getElementById('procedures-empty').classList.add('hidden');
            const container = document.getElementById('procedures-container');
            const template = document.getElementById('procedure-row-template').innerHTML;
            const newRow = template.replace(/\{INDEX\}/g, procedureIndex++);

            const div = document.createElement('div');
            div.innerHTML = newRow;
            container.appendChild(div.firstElementChild);
            calculateAll();
        }

        function removeProcedureRow(btn) {
            btn.closest('.procedure-row').remove();
            if (document.querySelectorAll('.procedure-row').length === 0) {
                document.getElementById('procedures-empty').classList.remove('hidden');
            }
            calculateAll();
        }

        async function loadPrices(select) {
            const row = select.closest('.procedure-row');
            const priceSelect = row.querySelector('.price-select');
            const procedureId = select.value;

            if (!procedureId) {
                priceSelect.disabled = true;
                priceSelect.innerHTML = '<option value="">-- Pilih Harga --</option>';
                calculateAll();
                return;
            }

            try {
                const response = await fetch(`/billings/prices/${procedureId}`);
                const prices = await response.json();

                priceSelect.disabled = false;
                let options = '<option value="">-- Pilih Harga --</option>';
                prices.forEach(price => {
                    options += `<option value="${price.id}" data-price="${price.unit_price}"> Rp ${new Intl.NumberFormat('id-ID').format(price.unit_price)}</option>`;
                });
                priceSelect.innerHTML = options;
            } catch (error) {
                console.error('Error loading prices:', error);
            }
            calculateAll();
        }

        function calculateAll() {
            let subtotal = 0;
            document.querySelectorAll('.procedure-row').forEach(row => {
                const priceSelect = row.querySelector('.price-select');
                const selectedPriceOption = priceSelect.options[priceSelect.selectedIndex];
                const price = selectedPriceOption ? parseFloat(selectedPriceOption.dataset.price || 0) : 0;

                row.querySelector('.price-display').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(price);
                row.querySelector('.price-input').value = price;
                subtotal += price;
            });

            const voucherSelect = document.getElementById('voucher_id');
            const selectedVoucher = voucherSelect.options[voucherSelect.selectedIndex];
            let discount = 0;

            if (selectedVoucher && selectedVoucher.value) {
                const type = selectedVoucher.dataset.type;
                const val = parseFloat(selectedVoucher.dataset.value || 0);
                const max = parseFloat(selectedVoucher.dataset.max || 0);

                if (type === 'percentage') {
                    discount = (subtotal * val) / 100;
                    if (max > 0 && discount > max) discount = max;
                } else {
                    discount = val;
                }
            }

            const total = Math.max(0, subtotal - discount);

            document.getElementById('display-subtotal').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal);
            document.getElementById('display-discount').innerText = '- Rp ' + new Intl.NumberFormat('id-ID').format(discount);
            document.getElementById('display-total').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);

            document.getElementById('input-subtotal').value = subtotal;
            document.getElementById('input-discount').value = discount;
            document.getElementById('input-total').value = total;
        }

        document.getElementById('insurance_id').addEventListener('change', function() {
            const insuranceId = this.value;
            const voucherSelect = document.getElementById('voucher_id');
            const options = voucherSelect.querySelectorAll('option');

            if (!insuranceId) {
                voucherSelect.disabled = true;
                voucherSelect.value = "";
                options.forEach(opt => { if (opt.value !== "") opt.hidden = true; });
            } else {
                voucherSelect.disabled = false;
                options.forEach(opt => {
                    if (opt.value === "") { opt.hidden = false; return; }
                    const vInsurance = opt.dataset.insurance;
                    if (vInsurance == insuranceId || !vInsurance || vInsurance === 'null' || vInsurance === '') {
                        opt.hidden = false;
                    } else {
                        opt.hidden = true;
                    }
                });
            }
            calculateAll();
        });

        document.getElementById('voucher_id').addEventListener('change', calculateAll);
    </script>

    <style>
        select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 1rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
        }
    </style>
</x-app-layout>
