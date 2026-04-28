<?php  
namespace App\Services;
use App\Models\LogActivity;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class LogActivityService{

    public static function log($module, $action, $description, $oldValues = [], $newValues = [])
    {
        $log = new LogActivity();
        $log->username = FacadesAuth::check() ? FacadesAuth::user()->name : 'System';
        $log->module = $module;
        $log->action = $action;
        $log->description = $description;
        $log->old_values = !empty($oldValues) ? json_encode($oldValues) : null;
        $log->new_values = !empty($newValues) ? json_encode($newValues) : null;
        $log->ip_address = request()->ip();
        $log->user_agent = request()->userAgent();
        $log->save();
    }
}