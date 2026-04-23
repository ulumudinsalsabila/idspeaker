<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateAboutTables extends Migration
{
    public function up()
    {
        Schema::create('tbl_about_main', function (Blueprint $table) {
            $table->id();
            $table->string('breadcrumb_title')->nullable();
            $table->string('section_title')->nullable();
            $table->text('section_content')->nullable();
            $table->string('story_title')->nullable();
            $table->text('story_subtitle')->nullable();
            $table->string('testimonial_title')->nullable();
            $table->text('testimonial_subtitle')->nullable();
            $table->timestamps();
        });

        Schema::create('tbl_about_story', function (Blueprint $table) {
            $table->id();
            $table->string('year', 20)->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('tbl_about_testimonial', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('role')->nullable();
            $table->string('image')->nullable();
            $table->text('quote')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        DB::table('tbl_about_main')->insert([
            'breadcrumb_title' => 'Tentang Kami',
            'section_title' => 'Semuanya Tentang Kami',
            'section_content' => "IDSpeaker adalah sebuah platform yang menjadi wadah bagi pencarian pembicara terpercaya dan profesional di berbagai bidang. Mereka menyediakan layanan untuk menghubungkan event organizer dengan pembicara yang memiliki keahlian dan pengalaman yang sesuai dengan kebutuhan acara.\n\nDengan menggunakan IDSpeaker, pengguna dapat dengan mudah menemukan pembicara yang dapat menginspirasi, memberikan wawasan, dan menyampaikan konten yang relevan dan bermutu tinggi. Platform ini tidak hanya memudahkan pencarian, tetapi juga memastikan bahwa setiap pembicara yang terdaftar telah melewati proses verifikasi untuk memastikan kualitas dan profesionalisme mereka dalam memberikan presentasi publik.",
            'story_title' => 'Tentang Kami',
            'story_subtitle' => 'Ikuti perjalanan kami dan lihat bagaimana IDSpeaker.com berkembang menjadi pemimpin dalam memberikan para pembicara terbaik.',
            'testimonial_title' => 'Testimoni',
            'testimonial_subtitle' => 'Inilah pendapat para pembicara setelah bergabung dengan IDSpeaker.com. Apa kata mereka tentang pengalaman mereka bersama kami?',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $story = [
            ['year' => '2018', 'title' => 'Peluncuran IDSpeaker.com', 'description' => 'Kami memulai perjalanan kami dengan meluncurkan IDSpeaker.com, sebuah platform yang menghubungkan para pembicara dengan acara-acara yang membutuhkan keahlian mereka.', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['year' => '2020', 'title' => 'Ekspansi Fitur', 'description' => 'Kami memperluas fitur platform kami untuk menyertakan alat canggih yang memungkinkan pembicara dan penyelenggara acara berinteraksi dengan lebih baik.', 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['year' => '2022', 'title' => 'Peningkatan Dukungan Pengguna', 'description' => 'Kami meningkatkan dukungan pengguna dengan menambahkan layanan chat langsung dan pusat bantuan yang lebih komprehensif.', 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['year' => '2024', 'title' => 'Inovasi Berkelanjutan', 'description' => 'Kami terus berkomitmen untuk inovasi dengan memperkenalkan teknologi terbaru dan solusi yang semakin maju.', 'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
        ];
        DB::table('tbl_about_story')->insert($story);

        $testimonials = [
            ['name' => 'Emma Sandoval', 'role' => 'Pembicara', 'image' => 'assets/images/testimonial/testimonial-1.jpg', 'quote' => 'Bergabung dengan IDSpeaker.com telah membuka banyak peluang baru untuk saya. Platform ini tidak hanya membantu saya menghubungkan dengan audiens yang tepat tetapi juga meningkatkan visibilitas saya sebagai pembicara profesional.', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'John Smith', 'role' => 'Pembicara', 'image' => 'assets/images/testimonial/testimonial-2.jpg', 'quote' => 'IDSpeaker.com memberikan platform yang luar biasa untuk membagikan pengetahuan dan keahlian saya. Proses pendaftaran yang mudah dan dukungan yang luar biasa membuat pengalaman saya sangat memuaskan.', 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sophie Johnson', 'role' => 'Pembicara', 'image' => 'assets/images/testimonial/testimonial-3.jpg', 'quote' => 'Menjadi bagian dari IDSpeaker.com telah membawa karir saya ke level berikutnya. Saya mendapatkan banyak kesempatan berbicara di acara-acara penting.', 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Michael Brown', 'role' => 'Pembicara', 'image' => 'assets/images/testimonial/testimonial-4.jpg', 'quote' => 'IDSpeaker.com tidak hanya membantu saya memperluas jangkauan audiens tetapi juga memberikan dukungan yang sangat baik untuk setiap acara yang saya hadiri.', 'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
        ];
        DB::table('tbl_about_testimonial')->insert($testimonials);
    }

    public function down()
    {
        Schema::dropIfExists('tbl_about_testimonial');
        Schema::dropIfExists('tbl_about_story');
        Schema::dropIfExists('tbl_about_main');
    }
}
