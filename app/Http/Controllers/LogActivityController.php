<?php

namespace App\Http\Controllers;

use App\Models\LogActivity;
use Illuminate\Http\Request;

class LogActivityController extends Controller
{
    public function index(Request $request)
    {
        $query = LogActivity::query();

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('username', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('action', 'like', '%' . $request->search . '%');
            });
        }

        $logs = $query->latest()->paginate(20)->withQueryString();
        $modules = LogActivity::select('module')->distinct()->pluck('module');

        return view('log-activities.index', compact('logs', 'modules'));
    }

    public function show($id)
    {
        $log = LogActivity::findOrFail($id);
        
        // Decode JSON values for better display
        $log->old_values_decoded = json_decode($log->old_values, true);
        $log->new_values_decoded = json_decode($log->new_values, true);
        
        return response()->json($log);
    }
}
