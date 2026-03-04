<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Update About page: timeline title/subtitle, testimonials to Indonesian names and punchy quotes.
     */
    public function up()
    {
        $main = DB::table('tbl_about_main')->first();
        if ($main) {
            DB::table('tbl_about_main')->where('id', $main->id)->update([
                'story_title' => 'Perjalanan Kami Membangun Yang Terbaik',
                'story_subtitle' => 'Dari startup kecil hingga platform speaker terpercaya di Indonesia — ini cerita kami.',
                'updated_at' => now(),
            ]);
        }

        $testimonials = [
            ['name' => 'Budi Santoso', 'role' => 'CEO, PT Maju Bersama', 'quote' => 'Proses booking speaker lewat IDSpeaker sangat cepat. Acara tahunan kami selalu sukses berkat pembicara yang tepat.'],
            ['name' => 'Dewi Lestari', 'role' => 'Event Manager, Startup Indonesia', 'quote' => 'Pembicara terverifikasi dan harga transparan. Satu platform untuk semua kebutuhan acara kami.'],
            ['name' => 'Ahmad Wijaya', 'role' => 'Pembicara & Konsultan', 'quote' => 'Sejak bergabung, jangkauan acara saya meluas. Tim IDSpeaker mendukung dari awal sampai acara selesai.'],
            ['name' => 'Siti Rahayu', 'role' => 'HRD, Perusahaan Swasta', 'quote' => 'Training internal kami selalu pakai speaker dari IDSpeaker. Kualitas terjaga, administrasi tidak ribet.'],
        ];

        $existing = DB::table('tbl_about_testimonial')->orderBy('id')->get();
        foreach ($existing as $i => $row) {
            $data = $testimonials[$i % count($testimonials)] ?? $testimonials[0];
            DB::table('tbl_about_testimonial')->where('id', $row->id)->update([
                'name' => $data['name'],
                'role' => $data['role'],
                'quote' => $data['quote'],
                'updated_at' => now(),
            ]);
        }
    }

    public function down()
    {
        $main = DB::table('tbl_about_main')->first();
        if ($main) {
            DB::table('tbl_about_main')->where('id', $main->id)->update([
            'story_title' => 'Tentang Kami',
            'story_subtitle' => 'Ikuti perjalanan kami dan lihat bagaimana IDSpeaker.com berkembang menjadi pemimpin dalam memberikan para pembicara terbaik.',
            'updated_at' => now(),
            ]);
        }

        $original = [
            ['name' => 'Emma Sandoval', 'role' => 'Pembicara', 'quote' => 'Bergabung dengan IDSpeaker.com telah membuka banyak peluang baru untuk saya. Platform ini tidak hanya membantu saya menghubungkan dengan audiens yang tepat tetapi juga meningkatkan visibilitas saya sebagai pembicara profesional.'],
            ['name' => 'John Smith', 'role' => 'Pembicara', 'quote' => 'IDSpeaker.com memberikan platform yang luar biasa untuk membagikan pengetahuan dan keahlian saya. Proses pendaftaran yang mudah dan dukungan yang luar biasa membuat pengalaman saya sangat memuaskan.'],
            ['name' => 'Sophie Johnson', 'role' => 'Pembicara', 'quote' => 'Menjadi bagian dari IDSpeaker.com telah membawa karir saya ke level berikutnya. Saya mendapatkan banyak kesempatan berbicara di acara-acara penting.'],
            ['name' => 'Michael Brown', 'role' => 'Pembicara', 'quote' => 'IDSpeaker.com tidak hanya membantu saya memperluas jangkauan audiens tetapi juga memberikan dukungan yang sangat baik untuk setiap acara yang saya hadiri.'],
        ];

        $existing = DB::table('tbl_about_testimonial')->orderBy('id')->get();
        foreach ($existing as $i => $row) {
            $data = $original[$i % count($original)] ?? $original[0];
            DB::table('tbl_about_testimonial')->where('id', $row->id)->update([
                'name' => $data['name'],
                'role' => $data['role'],
                'quote' => $data['quote'],
                'updated_at' => now(),
            ]);
        }
    }
};
