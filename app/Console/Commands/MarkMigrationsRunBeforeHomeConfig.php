<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MarkMigrationsRunBeforeHomeConfig extends Command
{
    /**
     * Nama migration dari mana kita anggap "mulai lagi" (migration ini belum dianggap run).
     *
     * @var string
     */
    const START_FROM = '2025_03_03_100000_seed_home_config_options';

    protected $signature = 'migrate:mark-done-before-home-config';

    protected $description = 'Tandai semua migration sebelum seed_home_config_options sebagai sudah dijalankan (supaya php artisan migrate hanya jalankan dari 2025_03_03)';

    public function handle()
    {
        $migrationsPath = database_path('migrations');
        $files = glob($migrationsPath . '/*.php');
        if ($files === false) {
            $this->error('Tidak bisa baca folder migrations.');
            return 1;
        }

        $existing = DB::table('migrations')->pluck('migration')->flip()->all();
        $batch = (int) DB::table('migrations')->max('batch') + 1;

        $names = [];
        foreach ($files as $path) {
            $names[] = basename($path, '.php');
        }
        sort($names);

        $toInsert = [];
        foreach ($names as $name) {
            if ($name >= self::START_FROM) {
                break; // Dari migration ini ke atas tidak kita tandai
            }
            if (isset($existing[$name])) {
                continue;
            }
            $toInsert[] = ['migration' => $name, 'batch' => $batch];
        }

        if (empty($toInsert)) {
            $this->info('Semua migration sebelum ' . self::START_FROM . ' sudah tercatat. Jalankan: php artisan migrate');
            return 0;
        }

        $nextId = (int) DB::table('migrations')->max('id') + 1;
        foreach ($toInsert as $row) {
            DB::table('migrations')->insert([
                'id' => $nextId++,
                'migration' => $row['migration'],
                'batch' => $row['batch'],
            ]);
            $this->line('  + ' . $row['migration']);
        }

        $this->info(count($toInsert) . ' migration ditandai sudah dijalankan. Selanjutnya jalankan: php artisan migrate');
        return 0;
    }
}
