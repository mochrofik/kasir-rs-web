<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class DashboardControler extends Controller
{
    protected $rsApiService;

    public function __construct(\App\Services\RSApiService $rsApiService)
    {
        $this->rsApiService = $rsApiService;
    }

    public function index(Request $request)
    {
        $query = Invoice::query();

        // Period Filtering
        if ($request->filled('period')) {
            switch ($request->period) {
                case 'now':
                    $query->whereDate('created_at', now()->toDateString());
                    break;
                case '1_week':
                    $query->where('created_at', '>=', now()->subWeek());
                    break;
                case '1_month':
                    $query->where('created_at', '>=', now()->subMonth());
                    break;
                case '1_year':
                    $query->where('created_at', '>=', now()->subYear());
                    break;
            }
        } elseif ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereDate('created_at', '>=', $request->start_date)
                  ->whereDate('created_at', '<=', $request->end_date);
        } else {
            // Default: Hari ini
            $query->whereDate('created_at', now()->toDateString());
            $request->merge(['period' => 'now']); // For UI highlighting
        }

        // Stats
        $totalTransaction = (clone $query)->whereIn('status', ['paid', 'pending'])->count();
        $totalRevenue = (clone $query)->where('status', 'paid')->sum('total_after_discount');
        $totalPending = (clone $query)->where('status', 'pending')->count();
        $totalCancelled = (clone $query)->where('status', 'cancelled')->count();

        // Chart Data: Group by Insurance
        $insuranceData = (clone $query)
            ->selectRaw('insurance_id, count(*) as total')
            ->groupBy('insurance_id')
            ->get();

        $insurances = collect($this->rsApiService->getInsurance())->keyBy('id');
        
        $chartData = [
            'labels' => $insuranceData->map(function($item) use ($insurances) {
                return $insurances->get($item->insurance_id)['name'] ?? 'Umum/Mandiri';
            }),
            'values' => $insuranceData->pluck('total'),
        ];

        // Trend Data: Revenue over time
        $trendResults = (clone $query)
            ->where('status', 'paid')
            ->selectRaw('DATE(created_at) as date, SUM(total_after_discount) as revenue')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $trendChart = [
            'labels' => $trendResults->map(fn($item) => \Carbon\Carbon::parse($item->date)->format('d M')),
            'values' => $trendResults->pluck('revenue'),
        ];

        return view('dashboard.index', compact(
            'totalTransaction', 
            'totalRevenue', 
            'totalPending', 
            'totalCancelled',
            'chartData',
            'trendChart'
        ));
    }
}
