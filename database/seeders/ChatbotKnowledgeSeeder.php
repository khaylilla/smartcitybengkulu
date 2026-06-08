<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ChatbotKnowledge;

class ChatbotKnowledgeSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'question' => 'Apa itu Diskominfo Kota Bengkulu?',
                'answer'   => 'Dinas Komunikasi dan Informatika (Diskominfo) Kota Bengkulu adalah perangkat daerah yang bertanggung jawab dalam bidang komunikasi, informatika, statistik, dan persandian di lingkungan Pemerintah Kota Bengkulu.',
                'keywords' => 'diskominfo, dinas komunikasi, informatika, bengkulu',
            ],
            [
                'question' => 'Apa itu Smart City Bengkulu?',
                'answer'   => 'Smart City Bengkulu adalah platform digital terpadu yang dikembangkan oleh Diskominfo Kota Bengkulu untuk meningkatkan kualitas pelayanan publik dan tata kelola pemerintahan melalui pemanfaatan teknologi informasi dan komunikasi secara modern dan berkelanjutan.',
                'keywords' => 'smart city, kota cerdas, digital, platform',
            ],
            [
                'question' => 'Apa saja layanan yang tersedia di Diskominfo?',
                'answer'   => 'Layanan utama Diskominfo Kota Bengkulu meliputi: pengelolaan sistem informasi pemerintah daerah, pengelolaan website resmi Kota Bengkulu, layanan pengaduan masyarakat online, pengelolaan infrastruktur jaringan dan telekomunikasi, serta layanan persandian dan keamanan informasi.',
                'keywords' => 'layanan, pelayanan, jasa, program, diskominfo',
            ],
            [
                'question' => 'Dimana alamat Diskominfo Kota Bengkulu?',
                'answer'   => 'Kantor Dinas Komunikasi dan Informatika Kota Bengkulu berlokasi di Jalan Adam Malik, Kota Bengkulu, Provinsi Bengkulu. Jam pelayanan: Senin–Jumat pukul 08.00–16.00 WIB.',
                'keywords' => 'alamat, lokasi, kantor, jalan, adam malik',
            ],
            [
                'question' => 'Bagaimana cara menyampaikan pengaduan?',
                'answer'   => 'Pengaduan masyarakat dapat disampaikan melalui platform LAPOR! (Layanan Aspirasi dan Pengaduan Online Rakyat) yang dapat diakses secara online, atau langsung datang ke Kantor Diskominfo Kota Bengkulu pada jam kerja.',
                'keywords' => 'pengaduan, lapor, keluhan, komplain, aduan',
            ],
            [
                'question' => 'Apa saja dimensi Smart City Bengkulu?',
                'answer'   => 'Smart City Bengkulu mencakup enam dimensi utama: Smart Governance (pemerintahan cerdas), Smart Economy (ekonomi cerdas), Smart Mobility (mobilitas cerdas), Smart Environment (lingkungan cerdas), Smart Living (kehidupan cerdas), dan Smart People (masyarakat cerdas).',
                'keywords' => 'dimensi, smart governance, smart economy, smart mobility, smart environment, smart living, smart people',
            ],
            [
                'question' => 'Bagaimana cara mengakses website Pemerintah Kota Bengkulu?',
                'answer'   => 'Website resmi Pemerintah Kota Bengkulu dapat diakses melalui portal Smart City Bengkulu yang memuat informasi terkini seputar kebijakan, program, berita, dan layanan pemerintah daerah.',
                'keywords' => 'website, situs, web, portal, akses, online',
            ],
            [
                'question' => 'Apa visi Diskominfo Kota Bengkulu?',
                'answer'   => 'Visi Diskominfo Kota Bengkulu adalah mewujudkan Kota Bengkulu yang cerdas, transparan, dan berdaya saing melalui teknologi informasi dan komunikasi yang modern, inovatif, dan berkelanjutan.',
                'keywords' => 'visi, misi, tujuan, goal, target',
            ],
            [
                'question' => 'Apa itu SPBE?',
                'answer'   => 'SPBE (Sistem Pemerintahan Berbasis Elektronik) adalah penyelenggaraan pemerintahan yang memanfaatkan teknologi informasi dan komunikasi untuk memberikan layanan kepada pengguna SPBE. Diskominfo Kota Bengkulu berperan aktif dalam implementasi SPBE di lingkungan Pemerintah Kota Bengkulu.',
                'keywords' => 'spbe, elektronik, e-government, digital government',
            ],
            [
                'question' => 'Bagaimana cara menghubungi Diskominfo?',
                'answer'   => 'Anda dapat menghubungi Diskominfo Kota Bengkulu dengan cara: (1) Datang langsung ke kantor di Jalan Adam Malik, Bengkulu, (2) Melalui layanan pengaduan online LAPOR!, (3) Melalui website resmi Pemerintah Kota Bengkulu.',
                'keywords' => 'kontak, hubungi, telepon, email, komunikasi',
            ],
        ];

        foreach ($data as $item) {
            ChatbotKnowledge::firstOrCreate(
                ['question' => $item['question']],
                array_merge($item, ['is_active' => true])
            );
        }

        $this->command->info('✅ ChatbotKnowledge seeded with ' . count($data) . ' entries.');
    }
}
