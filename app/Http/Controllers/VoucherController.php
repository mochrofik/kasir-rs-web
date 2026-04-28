<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use App\Services\LogActivityService;
use Illuminate\Http\Request;

use App\Services\VoucherService;
use App\Services\RSApiService;
use Illuminate\Support\Facades\Auth;

class VoucherController extends Controller
{
    protected $voucherService;
    protected $rsApiService;

    public function __construct(VoucherService $voucherService, RSApiService $rsApiService)
    {
        $this->voucherService = $voucherService;
        $this->rsApiService = $rsApiService;
    }

    public function index(Request $request)
    {
        $vouchers = $this->voucherService->getPaginatedVouchers(10, $request->search, $request->insurance_id);
        
        // Fetch insurances from API to map UUID to name
        $insurancesResponse = $this->rsApiService->getInsurance();
        $insurances = collect($insurancesResponse)->keyBy('id');

        return view('vouchers.index', compact('vouchers', 'insurances'));
    }
    public function create()
    {
        $insurances = $this->rsApiService->getInsurance() ?? [];
        return view('vouchers.create', compact('insurances'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'insurance_id' => 'required|string',
            'name' => 'required|string|max:255',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

       $voucher= Voucher::create($validated);

        LogActivityService::log(
            'voucher',
            'create',
            'Menambahkan voucher baru: ' . $voucher->name,
            [],
            $voucher->toArray()
        );

        return redirect()->route('vouchers.index')->with('success', 'Voucher berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $voucher = Voucher::findOrFail($id);
        $insurances = $this->rsApiService->getInsurance() ?? [];

        return view('vouchers.edit', compact('voucher', 'insurances'));
    }

    public function update(Request $request, $id)
    {
        $voucher = Voucher::findOrFail($id);
        
        $validated = $request->validate([
            'insurance_id' => 'required|string',
            'name' => 'required|string|max:255',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $oldData = $voucher->toArray();
        $voucher->update($validated);

        LogActivityService::log(
            'voucher',
            'update',
            'Mengubah voucher: ' . $voucher->name,
            $oldData,
            $voucher->toArray()
        );

        return redirect()->route('vouchers.index')->with('success', 'Voucher berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $voucher = Voucher::findOrFail($id);

        LogActivityService::log(
            'voucher',
            'delete',
            'Menghapus voucher: ' . $voucher->name,
            $voucher->toArray(),
            []
        );
        $voucher->delete();

        return redirect()->route('vouchers.index')->with('success', 'Voucher berhasil dihapus.');
    }
}
