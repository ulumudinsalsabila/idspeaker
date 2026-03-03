<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Appstract\Options\Option;

class SeedHomePageOptionsEnId extends Migration
{
    /**
     * Run the migrations.
     * Opsi halaman home: tentang IDSpeaker + 3 kartu CTA (Rancang Acara, Cari Speaker, Cari Program).
     * Bisa diedit oleh Admin di Dashboard > Options. Mendukung bahasa Inggris dan Indonesia.
     *
     * @return void
     */
    public function up()
    {
        $options = [
            // About IDSpeaker section (title + description per language, image already in previous migration)
            ['key' => 'AboutTitle_en', 'value' => 'About IDSpeaker'],
            ['key' => 'AboutTitle_id', 'value' => 'Tentang IDSpeaker'],
            ['key' => 'AboutDescription_en', 'value' => 'IDSpeaker is an all-in-one platform dedicated to bridging the gap between organizations, event planners, and individuals seeking growth, and a diverse network of verified, experienced professional speakers, trainers, and mentors. The platform offers personalized, impactful services such as seminars and workshops, corporate training, interactive webinars, panel discussions, motivational sessions, professional skill development programs, and one-on-one consulting and mentoring—all tailored to each client\'s specific goals, audience type, and delivery format, whether for in-person events, virtual sessions, or long-term development initiatives.'],
            ['key' => 'AboutDescription_id', 'value' => 'IDSpeaker adalah platform serba ada yang didedikasikan untuk menjembatani kebutuhan antara organisasi, perencana acara, dan individu yang ingin berkembang, dengan jaringan speaker, pelatih, dan mentor profesional yang berpengalaman dan telah terverifikasi dari berbagai bidang keahlian. Platform ini menawarkan layanan yang dipersonalisasi dan berdampak, seperti seminar dan lokakarya, pelatihan korporat, webinar interaktif, diskusi panel, sesi motivasi, program pengembangan keterampilan profesional, hingga konsultasi dan pendampingan satu-satu—semuanya disesuaikan dengan tujuan spesifik, jenis audiens, dan format penyampaian yang dibutuhkan oleh setiap klien, baik untuk acara tatap muka, sesi virtual, maupun inisiatif pengembangan jangka panjang.'],

            // Card 1: Rancang Acara / Plan Event
            ['key' => 'HomeCard1Image', 'value' => 'assets/images/speakers/speaker-2.jpg'],
            ['key' => 'HomeCard1Title_en', 'value' => 'Plan Event'],
            ['key' => 'HomeCard1Title_id', 'value' => 'Rancang Acara'],
            ['key' => 'HomeCard1Desc_en', 'value' => 'Design and deliver impactful self-growth events, workshops, and retreats—seamlessly managed from start to finish.'],
            ['key' => 'HomeCard1Desc_id', 'value' => 'Rancang dan jalankan acara, workshop, atau retret pengembangan diri yang berkesan—ditangani secara profesional dari awal hingga akhir.'],

            // Card 2: Cari Speaker / Find Speaker
            ['key' => 'HomeCard2Image', 'value' => 'assets/images/speakers/speaker-3.jpg'],
            ['key' => 'HomeCard2Title_en', 'value' => 'Find Speaker'],
            ['key' => 'HomeCard2Title_id', 'value' => 'Cari Speaker'],
            ['key' => 'HomeCard2Desc_en', 'value' => 'Find the right speaker to guide your personal or professional growth—so you don\'t have to do it alone.'],
            ['key' => 'HomeCard2Desc_id', 'value' => 'Temukan speaker yang tepat untuk mendampingi pengembangan diri atau karier Anda—karena Anda tidak harus menjalaninya sendiri.'],

            // Card 3: Cari Program / Find Program
            ['key' => 'HomeCard3Image', 'value' => 'assets/images/speakers/speaker-4.jpg'],
            ['key' => 'HomeCard3Title_en', 'value' => 'Find Program'],
            ['key' => 'HomeCard3Title_id', 'value' => 'Cari Program'],
            ['key' => 'HomeCard3Desc_en', 'value' => 'Choose a program package tailored to your goals—with structured support to help you grow with clarity and confidence.'],
            ['key' => 'HomeCard3Desc_id', 'value' => 'Pilih paket program yang dirancang sesuai tujuan Anda—dengan dukungan terstruktur agar Anda berkembang dengan percaya diri.'],
        ];

        foreach ($options as $option) {
            if (Option::where('key', $option['key'])->exists()) {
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

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $keys = [
            'AboutTitle_en', 'AboutTitle_id', 'AboutDescription_en', 'AboutDescription_id',
            'HomeCard1Image', 'HomeCard1Title_en', 'HomeCard1Title_id', 'HomeCard1Desc_en', 'HomeCard1Desc_id',
            'HomeCard2Image', 'HomeCard2Title_en', 'HomeCard2Title_id', 'HomeCard2Desc_en', 'HomeCard2Desc_id',
            'HomeCard3Image', 'HomeCard3Title_en', 'HomeCard3Title_id', 'HomeCard3Desc_en', 'HomeCard3Desc_id',
        ];
        Option::whereIn('key', $keys)->delete();
    }
}
