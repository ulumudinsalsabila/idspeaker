<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixTblReceiptPaymentReceiptIdAutoIncrement extends Migration
{
    /**
     * Run the migrations.
     * Memastikan kolom receipt_id pada tabel tbl_receipt_payment AUTO_INCREMENT agar insert via Eloquent tidak error.
     *
     * @return void
     */
    public function up()
    {
        $driver = DB::getDriverName();
        if ($driver !== 'mysql') {
            return;
        }

        $database = (string) DB::getDatabaseName();
        $columns = DB::select(
            "SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_KEY, EXTRA
             FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?",
            [$database, 'tbl_receipt_payment']
        );

        if (empty($columns)) {
            return;
        }

        $autoColumns = [];
        $hasReceiptId = false;
        $receiptIdIsAuto = false;
        foreach ($columns as $col) {
            $name = (string) ($col->COLUMN_NAME ?? '');
            $extra = strtolower((string) ($col->EXTRA ?? ''));
            if ($name === 'receipt_id') {
                $hasReceiptId = true;
                $receiptIdIsAuto = str_contains($extra, 'auto_increment');
            }
            if (str_contains($extra, 'auto_increment')) {
                $autoColumns[] = $name;
            }
        }

        if (!$hasReceiptId) {
            return;
        }

        if ($receiptIdIsAuto) {
            return;
        }

        if (!empty($autoColumns) && !(count($autoColumns) === 1 && $autoColumns[0] === 'receipt_id')) {
            return;
        }

        // Ensure receipt_id is indexed (AUTO_INCREMENT must be a key).
        $hasIndex = false;
        $stats = DB::select(
            "SELECT INDEX_NAME, COLUMN_NAME
             FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?",
            [$database, 'tbl_receipt_payment', 'receipt_id']
        );
        if (!empty($stats)) {
            $hasIndex = true;
        }
        if (!$hasIndex) {
            DB::statement('ALTER TABLE tbl_receipt_payment ADD INDEX tbl_receipt_payment_receipt_id_index (receipt_id)');
        }

        DB::statement('ALTER TABLE tbl_receipt_payment MODIFY COLUMN receipt_id INT UNSIGNED NOT NULL AUTO_INCREMENT');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Tidak revert
    }
}

