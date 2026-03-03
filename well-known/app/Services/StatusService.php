<?php 

namespace App\Services;

use App\Models\Status;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class StatusService {
    /**
     * Ambil semua status dari database dan simpan ke cache.
     */
    public static function getStatus() {
        return Cache::remember('system_status', 3600, function () {
            $statuses = DB::table('tbl_status')
                ->select('status_name', 'system_code', 'description')
                ->get();

            $groupedStatuses = [];
            foreach ($statuses as $status) {
                $groupedStatuses[$status->status_name] = [
                    'system_code' => $status->system_code,
                    'status_name' => $status->status_name,
                    'description' => $status->description,
                ];
            }

            return $groupedStatuses;
        });
    }
    
    public static function getCodeByName() {
        return Cache::remember('system_status_code', 3600, function () {
            return Status::pluck('system_code', 'status_name')->toArray();
        });
    }
    
    public static function getDescByName() {
        return Cache::remember('system_status_desc', 3600, function () {
            return Status::pluck('description', 'status_name')->toArray();
        });
    }
}
