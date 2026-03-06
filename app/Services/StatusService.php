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

    /**
     * Satu sumber kebenaran untuk tampilan status di list (table) dan modal.
     * Mengembalikan: code (untuk logic Approve/Completed), label (teks tampil), class (badge CSS).
     *
     * @param \App\Models\Status|null $status
     * @return array{code: string, label: string, class: string}
     */
    public static function getDisplayForStatus($status)
    {
        $statusName = $status ? trim((string) ($status->status_name ?? '')) : '';
        $systemCode = $status ? trim((string) ($status->system_code ?? '')) : '';

        $labels = [
            'on_process' => 'On Progress',
            'on_progress' => 'On Progress',
            'completed' => 'Completed',
            'complate' => 'Completed',
            'cancelled' => 'Cancelled',
            'requested' => 'Requested',
            'soon' => 'Requested',
            'paid' => 'Paid',
            'transfered' => 'Transfered',
            'waiting_for_payment' => 'Waiting for Payment',
        ];

        $classes = [
            'on_process' => 'status-on-progress',
            'on_progress' => 'status-on-progress',
            'completed' => 'status-completed',
            'complate' => 'status-completed',
            'cancelled' => 'status-cancelled',
            'requested' => 'status-requested',
            'soon' => 'status-requested',
            'paid' => 'status-paid',
            'transfered' => 'status-transfered',
            'waiting_for_payment' => 'status-waiting',
        ];
        // In this project, tbl_status often uses status_name as the "code" (requested/on_process/etc),
        // while system_code stores a numeric/string value (e.g. the status_id or other config value).
        // For UI logic, prefer deriving the code from status_name when it matches known codes.
        $keyFromName = strtolower(preg_replace('/[\s\-]+/u', '_', $statusName));
        $keyFromName = preg_replace('/_+/', '_', $keyFromName);
        $keyFromSystem = strtolower($systemCode);
        $keyFromSystem = preg_replace('/_+/', '_', $keyFromSystem);

        $key = '';
        if ($keyFromName !== '' && (isset($labels[$keyFromName]) || isset($classes[$keyFromName]))) {
            $key = $keyFromName;
        } elseif ($keyFromSystem !== '' && (isset($labels[$keyFromSystem]) || isset($classes[$keyFromSystem]))) {
            $key = $keyFromSystem;
        } else {
            $key = $keyFromName !== '' ? $keyFromName : $keyFromSystem;
        }

        $label = $labels[$key] ?? ($statusName ?: '-');
        $class = $classes[$key] ?? 'status-default';

        return [
            'code' => $key ?: '',
            'label' => $label,
            'class' => $class,
        ];
    }
}
