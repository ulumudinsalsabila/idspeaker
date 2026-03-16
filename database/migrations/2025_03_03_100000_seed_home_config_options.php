<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Appstract\Options\Option;

class SeedHomeConfigOptions extends Migration
{
    /**
     * Run the migrations.
     * Menambah key konfigurasi untuk halaman home, layout, dan contact.
     * Nilai bisa diubah via Dashboard > Settings.
     *
     * @return void
     */
    public function up()
    {
        $options = [
            ['key' => 'HeroImage', 'value' => 'https://html.themegenix.com/evente/assets/img/hero/hero-3/slider-2.jpg'],
            ['key' => 'WhatsApp', 'value' => 'https://wa.me/62895411149046'],
            ['key' => 'AboutImage', 'value' => 'assets/images/h-about.jpg'],
            ['key' => 'Website', 'value' => 'https://life-coach.id'],
            ['key' => 'Googlemap', 'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.4638696510567!2d106.78614707415599!3d-6.201043560842716!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ed8b2fc90d7b%3A0xae404f9cace35cf1!2sJl.%20Pangkalan%20Jati%201%20No.45%2C%20Gandul%2C%20Kec.%20Cinere%2C%20Kota%20Depok%2C%20Jawa%20Barat%2016512!5e0!3m2!1sid!2sid!4v1712472845283!5m2!1sid!2sid'],
            ['key' => 'Address', 'value' => 'Jalan Pangkalan Jati 1 RT. 027 RW. 008 No. 45 Kelurahan Gandul, Kecamatan Cinere, Kota Depok, Jawa Barat 16512, Indonesia'],
            ['key' => 'PhoneNumber', 'value' => '+62 8954 1114 9046'],
            ['key' => 'Email', 'value' => 'hallo@life-coach.id'],
            ['key' => 'Instagram', 'value' => 'https://www.instagram.com/lifecoach.id/'],
        ];

        foreach ($options as $option) {
            if (Option::where('key', $option['key'])->exists()) {
                continue;
            }
            // Beberapa environment punya tabel options dengan id non-AUTO_INCREMENT; gunakan insert manual
            $maxId = (int) DB::table('options')->max('id');
            // Option model cast value ke json, simpan konsisten
            $value = is_string($option['value']) ? json_encode($option['value']) : $option['value'];
            DB::table('options')->insert([
                'id'    => $maxId + 1,
                'key'   => $option['key'],
                'value' => $value,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $keys = [
            'HeroImage', 'WhatsApp', 'AboutImage', 'Website', 'Googlemap',
            'Address', 'PhoneNumber', 'Email',
        ];
        Option::whereIn('key', $keys)->delete();
    }
}
