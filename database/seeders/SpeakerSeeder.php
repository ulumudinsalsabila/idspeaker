<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Speaker;
use App\Models\Topic;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class SpeakerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds 20 speakers with relevant names and images from public/assets/images/speakers.
     * All fields filled; description combines name and profession.
     *
     * @return void
     */
    public function run()
    {
        $images = [
            'assets/images/speakers/speaker-1.jpeg',
            'assets/images/speakers/speaker-2.jpg',
            'assets/images/speakers/speaker-3.jpg',
            'assets/images/speakers/speaker-4.jpg',
            'assets/images/speakers/speaker-5.jpg',
            'assets/images/speakers/speaker-6.jpg',
            'assets/images/speakers/speaker-11.jpg',
        ];

        $speakers = [
            ['name' => 'Andi Wijaya', 'profession' => 'Leadership & Motivational Speaker', 'description' => 'Andi Wijaya adalah Leadership & Motivational Speaker yang telah mengisi ratusan seminar dan workshop di dalam maupun luar negeri. Sebagai mantan eksekutif di perusahaan multinasional, Andi membagikan pengalaman nyata memimpin tim dan mengubah mindset organisasi. Materinya fokus pada kepemimpinan berbasis nilai, membangun budaya kerja positif, dan menggerakkan perubahan yang berkelanjutan.'],
            ['name' => 'Budi Santoso', 'profession' => 'Digital Marketing Expert', 'description' => 'Budi Santoso adalah Digital Marketing Expert dengan lebih dari 12 tahun pengalaman membantu brand besar mengoptimalkan strategi digital. Ia kerap berbicara tentang content marketing, social media strategy, SEO, dan performance marketing. Budi percaya bahwa pemasaran digital yang efektif harus menyentuh data, kreativitas, dan pemahaman mendalam tentang perilaku konsumen.'],
            ['name' => 'Citra Dewi', 'profession' => 'HR & Talent Development Speaker', 'description' => 'Citra Dewi adalah HR & Talent Development Speaker yang mendampingi banyak perusahaan dalam transformasi SDM dan program pengembangan kepemimpinan. Topik yang sering ia bawakan antara lain talent management, employee engagement, diversity & inclusion, serta desain organisasi yang siap menghadapi perubahan. Citra menggabungkan teori HR modern dengan praktik terbaik di lapangan.'],
            ['name' => 'Dedi Pratama', 'profession' => 'Entrepreneur & Startup Coach', 'description' => 'Dedi Pratama adalah Entrepreneur & Startup Coach yang telah mendirikan dan mendampingi puluhan startup dari fase ide hingga scaling. Ia berbagi pengalaman tentang validasi ide bisnis, fundraising, product-market fit, dan membangun tim yang tangguh. Dedi dikenal dengan gaya presentasi yang praktis dan penuh contoh kasus dari ekosistem startup Indonesia.'],
            ['name' => 'Eka Putra', 'profession' => 'Financial Literacy Speaker', 'description' => 'Eka Putra adalah Financial Literacy Speaker yang giat mengampanyekan literasi keuangan untuk masyarakat luas dan karyawan. Materinya mencakup perencanaan keuangan pribadi, investasi dasar, manajemen utang, dan persiapan dana pensiun. Eka menyampaikan topik keuangan dengan bahasa yang mudah dipahami dan relevan dengan konteks kehidupan sehari-hari.'],
            ['name' => 'Fitri Handayani', 'profession' => 'Personal Branding Specialist', 'description' => 'Fitri Handayani adalah Personal Branding Specialist yang membantu profesional dan pebisnis membangun citra yang konsisten di dunia kerja dan media sosial. Ia sering berbicara tentang personal branding di era digital, storytelling, dan positioning diri. Fitri menekankan bahwa personal brand yang kuat bermula dari kejelasan nilai dan konsistensi dalam berkomunikasi.'],
            ['name' => 'Gilang Ramadhan', 'profession' => 'Technology & Innovation Speaker', 'description' => 'Gilang Ramadhan adalah Technology & Innovation Speaker dengan latar belakang teknik dan pengalaman di industri teknologi. Ia membawakan topik seperti digital transformation, inovasi berbasis teknologi, dan adaptasi bisnis di era disruptif. Gilang menghubungkan perkembangan tech dengan strategi bisnis dan kepemimpinan agar audiens dapat mengambil langkah konkret.'],
            ['name' => 'Hesti Kusuma', 'profession' => 'Women Leadership Coach', 'description' => 'Hesti Kusuma adalah Women Leadership Coach yang fokus pada pengembangan kepemimpinan perempuan dan kesetaraan di tempat kerja. Ia berbagi strategi menghadapi bias, membangun karier, dan memadukan peran kepemimpinan dengan kehidupan pribadi. Hesti menginspirasi audiens dengan kisah nyata dan framework yang dapat langsung diterapkan.'],
            ['name' => 'Irfan Hakim', 'profession' => 'Public Speaking Trainer', 'description' => 'Irfan Hakim adalah Public Speaking Trainer yang melatih ribuan profesional dan pemimpin untuk tampil percaya diri di depan audiens. Materinya meliputi struktur presentasi, penguasaan panggung, pengaturan suara dan bahasa tubuh, serta menangani pertanyaan sulit. Irfan menggabungkan teknik komunikasi dengan latihan praktik agar peserta langsung merasakan peningkatan.'],
            ['name' => 'Joko Susilo', 'profession' => 'Sales & Business Development', 'description' => 'Joko Susilo adalah praktisi Sales & Business Development dengan track record meningkatkan penjualan di berbagai industri. Ia berbagi metode selling yang beretika, membangun relasi jangka panjang, dan mengembangkan pipeline bisnis. Joko menekankan bahwa penjualan yang berkelanjutan dibangun dari kepercayaan dan pemecahan masalah pelanggan.'],
            ['name' => 'Kartika Sari', 'profession' => 'Communication & Presentation Expert', 'description' => 'Kartika Sari adalah Communication & Presentation Expert yang membantu organisasi dan individu menyampaikan pesan dengan jelas dan persuasif. Topik yang ia bawakan mencakup persuasive communication, presentasi bisnis, dan komunikasi lintas generasi. Kartika memadukan prinsip komunikasi dengan studi kasus dari dunia korporat dan pemerintahan.'],
            ['name' => 'Luki Pratama', 'profession' => 'AI & Digital Transformation Speaker', 'description' => 'Luki Pratama adalah AI & Digital Transformation Speaker yang mendampingi perusahaan dalam mengadopsi teknologi dan kecerdasan buatan. Ia menjelaskan peluang dan tantangan AI, use case di berbagai sektor, serta langkah praktis memulai transformasi digital. Luki menyampaikan topik teknis dengan cara yang mudah dicerna bagi pemimpin non-teknis.'],
            ['name' => 'Maya Kusuma', 'profession' => 'Mindset & Productivity Coach', 'description' => 'Maya Kusuma adalah Mindset & Productivity Coach yang fokus pada pengembangan kebiasaan, manajemen waktu, dan pola pikir growth mindset. Ia berbagi teknik produktivitas yang terbukti efektif serta cara mengatasi prokrastinasi dan burnout. Maya mendorong audiens untuk bekerja lebih cerdas dan menjaga keseimbangan hidup.'],
            ['name' => 'Nugroho Adi', 'profession' => 'Corporate Strategy Consultant', 'description' => 'Nugroho Adi adalah Corporate Strategy Consultant yang membantu dewan direksi dan manajemen menyusun dan menjalankan strategi bisnis. Ia sering berbicara tentang strategic planning, competitive advantage, M&A, dan perubahan organisasi. Nugroho membawakan materi dengan pendekatan analitis dan dilengkapi contoh dari berbagai industri.'],
            ['name' => 'Oki Setiawan', 'profession' => 'Youth & Career Development Speaker', 'description' => 'Oki Setiawan adalah Youth & Career Development Speaker yang giat mendampingi generasi muda dalam merencanakan karier dan mengembangkan soft skills. Topik yang ia bawakan antara lain career planning, networking, dan persiapan memasuki dunia kerja. Oki menyampaikan materi dengan energi tinggi dan konten yang relevan dengan kebutuhan milenial dan Gen Z.'],
            ['name' => 'Putri Maharani', 'profession' => 'Sustainability & ESG Speaker', 'description' => 'Putri Maharani adalah Sustainability & ESG Speaker yang mendorong perusahaan mengintegrasikan praktik berkelanjutan dan tata kelola yang baik. Ia membawakan topik environmental, social, and governance (ESG), sustainability reporting, dan green business. Putri menghubungkan isu keberlanjutan dengan strategi bisnis dan reputasi jangka panjang.'],
            ['name' => 'Rina Melati', 'profession' => 'Customer Experience Expert', 'description' => 'Rina Melati adalah Customer Experience Expert dengan pengalaman mendesain dan mengukur pengalaman pelanggan di sektor retail dan jasa. Ia berbagi prinsip customer journey, service design, dan cara membangun loyalitas melalui pengalaman yang konsisten. Rina menekankan bahwa CX yang baik bermula dari pemahaman mendalam tentang kebutuhan pelanggan.'],
            ['name' => 'Siti Aminah', 'profession' => 'Education & Learning Specialist', 'description' => 'Siti Aminah adalah Education & Learning Specialist yang fokus pada pengembangan metode pembelajaran dan peningkatan kualitas pendidikan. Ia sering berbicara tentang pembelajaran aktif, kurikulum abad 21, dan peran teknologi dalam pendidikan. Siti membagikan pengalaman dari dunia akademik dan pelatihan korporat.'],
            ['name' => 'Taufik Hidayat', 'profession' => 'Change Management Speaker', 'description' => 'Taufik Hidayat adalah Change Management Speaker yang mendampingi organisasi melalui proses transformasi dan perubahan besar. Ia membawakan topik change leadership, manajemen resistensi, dan komunikasi selama perubahan. Taufik menggabungkan model change management dengan pengalaman memimpin program perubahan di berbagai perusahaan.'],
            ['name' => 'Umar Abdullah', 'profession' => 'Islamic Leadership & Ethics Speaker', 'description' => 'Umar Abdullah adalah Islamic Leadership & Ethics Speaker yang mengintegrasikan nilai-nilai kepemimpinan Islam dengan praktik bisnis dan manajemen modern. Ia berbagi tentang kepemimpinan berbasis akhlak, etika bisnis dalam perspektif Islam, dan keseimbangan antara target bisnis dengan tanggung jawab sosial. Umar menyampaikan materi dengan pendekatan yang inklusif dan aplikatif.'],
        ];

        $topics = Topic::pluck('topic_id')->toArray();
        $topicCount = count($topics);
        $firstUser = DB::table('tbl_user')->first();
        $userId = $firstUser ? $firstUser->user_id : '';

        foreach ($speakers as $i => $data) {
            $imgIndex = $i % count($images);
            $slug = Str::slug($data['name']);
            $email = Str::lower(Str::replace(' ', '.', $slug)) . '@idspeaker.com';
            $shortBio = Str::limit($data['description'], 160);

            $speaker = Speaker::firstOrCreate(
                ['speaker_name' => $data['name']],
                [
                    'speaker_name' => $data['name'],
                    'profession' => $data['profession'],
                    'description' => $data['description'],
                    'short_bio' => $shortBio,
                    'img_speaker' => $images[$imgIndex],
                    'email' => $email,
                    'phone' => '62812' . str_pad((string) ($i + 1), 15, '0', STR_PAD_LEFT),
                    'website' => 'https://www.idspeaker.com/speaker/' . $slug,
                    'user_id' => $userId ?: null,
                    'base_price' => 1500000 + ($i * 100000),
                    'instagram' => 'https://instagram.com/' . Str::lower(Str::replace([' ', '.'], '', $slug)),
                    'facebook' => 'https://facebook.com/' . Str::lower(Str::replace(' ', '', $slug)),
                    'twitter' => 'https://twitter.com/' . Str::lower(Str::replace(' ', '', $slug)),
                    'linkedin' => 'https://linkedin.com/in/' . Str::lower(Str::replace(' ', '-', $slug)),
                    'youtube' => 'https://youtube.com/@' . Str::lower(Str::replace(' ', '', $slug)),
                    'location' => 'Jakarta, Indonesia',
                    'experience_years' => 5 + ($i % 10),
                    'cv_path' => 'documents/speakers/cv-' . $slug . '.pdf',
                ]
            );

            if ($topicCount > 0 && $speaker->wasRecentlyCreated) {
                $attachTopics = [
                    $topics[$i % $topicCount],
                    $topics[($i + 1) % $topicCount],
                ];
                $speaker->topics()->syncWithoutDetaching(array_unique($attachTopics));
            }
        }

        $this->command->info('Seeded 20 speakers with images from assets/images/speakers.');
    }
}
