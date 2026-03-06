<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusSeeder extends Seeder
{
    /**
     * Ensure tbl_status has required workflow statuses and core config keys.
     * Safe to re-run: inserts missing keys only.
     *
     * Note: In this project, tbl_status stores "key/value" style rows where:
     * - status_name is the key (e.g. requested, on_process, ppn, price_formula)
     * - system_code stores the value (often numeric string)
     *
     * For workflow statuses, we keep the existing convention:
     * system_code equals the status_id (as string), so legacy code using config('system.status.*') keeps working.
     *
     * @return void
     */
    public function run()
    {
        $requiredKeys = [
            // Workflow status keys
            'requested' => ['description' => 'Menunggu Persetujuan'],
            'on_process' => ['description' => 'Dalam Proses'],
            'waiting_for_payment' => ['description' => 'Menunggu Pembayaran'],
            'transfered' => ['description' => 'Sudah Transfer'],
            'paid' => ['description' => 'Sudah Dibayar'],
            'completed' => ['description' => 'Selesai'],
            'cancelled' => ['description' => 'Dibatalkan'],
        ];

        foreach ($requiredKeys as $key => $meta) {
            $exists = DB::table('tbl_status')->where('status_name', $key)->exists();
            if ($exists) {
                continue;
            }

            $maxId = (int) DB::table('tbl_status')->max('status_id');
            $newId = $maxId + 1;
            DB::table('tbl_status')->insert([
                'status_id' => $newId,
                'status_name' => $key,
                'system_code' => (string) $newId,
                'description' => $meta['description'] ?? null,
            ]);
        }
    }
}

