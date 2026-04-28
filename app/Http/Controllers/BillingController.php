<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceDetail;
use Illuminate\Http\Request;

use App\Services\RSApiService;
use App\Models\Voucher;
use App\Services\LogActivityService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BillingController extends Controller
{
    protected $rsApiService;
    protected $logActivityService;

    public function __construct(RSApiService $rsApiService, LogActivityService $logActivityService)
    {
        $this->rsApiService = $rsApiService;
        $this->logActivityService = $logActivityService;
    }

    public function index()
    {
        $insurances = $this->rsApiService->getInsurance() ?? [];
        $procedures = $this->rsApiService->getProcedures() ?? [];
        $vouchers = Voucher::where('end_date', '>=', now())
            ->orWhereNull('end_date')
            ->get();

        return view('billings.index', compact('insurances', 'procedures', 'vouchers'));
    }

    public function getPrices($procedure_id)
    {
        $prices = $this->rsApiService->getProceduresPrice($procedure_id);
        return response()->json($prices);
    }

    public function store(Request $request)
    {

        $messages = [
            'patient_name.required' => 'Mohon isi nama pasien',
            'insurance_id.required' => 'Mohon isi asuransi',
            'details.required' => 'Mohon isi detail tindakan',
        ];

          $validation = Validator::make($request->all(), [
            'patient_name' => 'required|string',
            'insurance_id' => 'required',
            'details' => 'required|array|min:1',

        ], $messages);

        
        if($validation->fails()){
            return back()->withErrors($validation)->withInput();
            
        }
        DB::transaction(function () use ($request) {
            
        });
        
        try {
            DB::beginTransaction();
            
            $procedures = collect($this->rsApiService->getProcedures())->keyBy('id');

            if(isset($request->voucher_id) && !empty($request->voucher_id)){
                $vouchers = Voucher::find($request->voucher_id);
            }
            
            $invoiceNumber = 'INV/' . now()->format('Ymd') . '/' . strtoupper(Str::random(5));

            $voucher = $vouchers ??  null;

            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'patient_name' => $request->patient_name,
                'user_id' => Auth::user()->id ?? 1, // Fallback for testing
                'insurance_id' => $request->insurance_id,
                'voucher_id' => $request->voucher_id,
                'voucher_name' => $voucher ? $voucher->name : null,
                'total_before_discount' => $request->total_before_discount,
                'discount_amount' => $request->discount_amount,
                'total_after_discount' => $request->total_after_discount,
                'status' => 'pending',
            ]);

            foreach ($request->details as $detail) {
                $procedure = $procedures->get($detail['procedure_id']);
                
                InvoiceDetail::create([
                    'invoice_id' => $invoice->id,
                    'procedure_id' => $detail['procedure_id'],
                    'procedure_name' => $procedure ? $procedure['name'] : 'Tindakan Tidak Diketahui',
                    'procedure_price_id' => $detail['procedure_price_id'],
                    'price' => $detail['price'],
                ]);
            }


            LogActivityService::log(
                'invoice',
                'create',
                'Membuat invoice baru: ' . $invoice->invoice_number,
                [],
                $invoice->load('details')->toArray()
            );

            DB::commit();

            return redirect()->route('billings.index')->with('success', 'Tagihan berhasil disimpan! Nomor Invoice: ' . $invoiceNumber);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan tagihan: ' . $e->getMessage());
        }
    }
}
