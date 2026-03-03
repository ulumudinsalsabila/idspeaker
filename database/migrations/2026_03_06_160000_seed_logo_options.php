<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class SeedLogoOptions extends Migration
{
    public function up()
    {
        $options = [
            ['key' => 'logo', 'value' => 'images/logo-idspeaker.png'],
            ['key' => 'SiteLogoWhite', 'value' => 'assets/images/logo-white.png'],
        ];

        foreach ($options as $option) {
            if (DB::table('options')->where('key', $option['key'])->exists()) {
                continue;
            }
            $maxId = (int) DB::table('options')->max('id');
            $value = is_string($option['value']) ? json_encode($option['value']) : $option['value'];
            DB::table('options')->insert([
                'id'    => $maxId + 1,
                'key'   => $option['key'],
                'value' => $value,
            ]);
        }
    }

    public function down()
    {
        DB::table('options')->whereIn('key', ['logo', 'SiteLogoWhite'])->delete();
    }
}
