<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixOptionsTableIdAutoIncrement extends Migration
{
    /**
     * Run the migrations.
     * Memastikan kolom id pada tabel options AUTO_INCREMENT agar insert tanpa id (via Option model) tidak error.
     *
     * @return void
     */
    public function up()
    {
        $driver = DB::getDriverName();
        if ($driver !== 'mysql') {
            return;
        }

        // MariaDB/MySQL requirement:
        // - only one AUTO_INCREMENT column allowed
        // - AUTO_INCREMENT column must be indexed (key)
        // This migration is defensive because some environments may have a non-standard `options` table.

        $database = (string) DB::getDatabaseName();
        $columns = DB::select(
            "SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_KEY, EXTRA
             FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?",
            [$database, 'options']
        );

        if (empty($columns)) {
            return;
        }

        $autoColumns = [];
        $hasId = false;
        $idIsAuto = false;
        foreach ($columns as $col) {
            $name = (string) ($col->COLUMN_NAME ?? '');
            $extra = strtolower((string) ($col->EXTRA ?? ''));
            if ($name === 'id') {
                $hasId = true;
                $idIsAuto = str_contains($extra, 'auto_increment');
            }
            if (str_contains($extra, 'auto_increment')) {
                $autoColumns[] = $name;
            }
        }

        if (!$hasId) {
            return;
        }

        // If id is already AUTO_INCREMENT, nothing to do.
        if ($idIsAuto) {
            return;
        }

        // If there is already another AUTO_INCREMENT column, do not attempt to add a second one.
        if (!empty($autoColumns) && !(count($autoColumns) === 1 && $autoColumns[0] === 'id')) {
            return;
        }

        // Ensure `id` is indexed (AUTO_INCREMENT must be a key).
        $idHasIndex = false;
        $stats = DB::select(
            "SELECT INDEX_NAME, COLUMN_NAME
             FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?",
            [$database, 'options', 'id']
        );
        if (!empty($stats)) {
            $idHasIndex = true;
        }
        if (!$idHasIndex) {
            DB::statement('ALTER TABLE options ADD INDEX options_id_index (id)');
        }

        // Finally, set AUTO_INCREMENT on id.
        DB::statement('ALTER TABLE options MODIFY COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Tidak revert; tabel options tetap pakai increments dari create_options_table
    }
}
