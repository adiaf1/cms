<?php

namespace Database\Seeders;

use App\Models\PersonalBrandProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PersonalBrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $profile = PersonalBrandProfile::updateOrCreate([
                'brand_name' => 'Nama Anda',
            ], [
                'initials' => 'NA',
                'page_title' => 'Nama Anda - Personal Branding',
                'meta_description' => 'Website personal branding untuk profesional digital, konsultan, kreator, dan founder.',
                'eyebrow' => 'Personal brand untuk karya digital',
                'headline' => 'Membangun kepercayaan lewat strategi, desain, dan eksekusi yang rapi.',
                'subheadline' => 'Saya membantu bisnis, komunitas, dan profesional membuat identitas digital yang jelas, terasa kredibel, dan mudah dikembangkan menjadi konten, website, serta pengalaman pelanggan.',
                'hero_image_path' => 'assets/img/pages/profile-banner.png',
                'hero_illustration_path' => 'assets/img/illustrations/man-with-laptop.png',
                'hero_note' => 'Brand yang kuat bukan paling ramai. Brand yang kuat adalah yang paling mudah dipercaya.',
                'primary_cta_label' => 'Lihat Karya',
                'primary_cta_url' => '#karya',
                'secondary_cta_label' => 'Hubungi Saya',
                'secondary_cta_url' => '#kontak',
                'contact_eyebrow' => 'Kontak',
                'contact_headline' => 'Siap membangun personal brand yang lebih rapi dan mudah dipercaya?',
                'contact_description' => 'Kirim pesan untuk diskusi project, kolaborasi, atau pengembangan CMS personal branding berikutnya.',
                'contact_email' => 'hello@namaanda.com',
                'is_active' => true,
            ]);

            $profile->stats()->delete();
            $profile->stats()->createMany([
                ['value' => '24+', 'label' => 'Project identitas dan website', 'sort_order' => 1],
                ['value' => '8', 'label' => 'Tahun pengalaman digital', 'sort_order' => 2],
                ['value' => '3x', 'label' => 'Lebih jelas dari sisi positioning', 'sort_order' => 3],
            ]);

            $profile->services()->delete();
            $profile->services()->createMany([
                [
                    'icon_key' => 'shield',
                    'title' => 'Brand Direction',
                    'description' => 'Menentukan posisi, pesan utama, tone komunikasi, dan narasi profil agar audiens langsung paham nilai yang kamu bawa.',
                    'sort_order' => 1,
                ],
                [
                    'icon_key' => 'content',
                    'title' => 'Content System',
                    'description' => 'Menyusun pilar konten, halaman profil, studi kasus, dan alur publikasi supaya personal brand konsisten tanpa terasa kaku.',
                    'sort_order' => 2,
                ],
                [
                    'icon_key' => 'website',
                    'title' => 'Website Portfolio',
                    'description' => 'Membangun landing page, portofolio, dan struktur CMS ringan agar halaman bisa tumbuh bersama karya baru.',
                    'sort_order' => 3,
                ],
            ]);

            $profile->projects()->delete();
            $profile->projects()->createMany([
                [
                    'title' => 'Profil profesional untuk konsultan bisnis',
                    'description' => 'Landing page dengan positioning jelas, halaman layanan, daftar klien, dan CTA konsultasi yang mudah ditemukan.',
                    'result_label' => 'Brand clarity + website launch',
                    'tags' => ['Website', 'Branding', 'CMS'],
                    'sort_order' => 1,
                    'is_featured' => true,
                ],
                [
                    'title' => 'Portofolio kreator edukasi',
                    'description' => 'Struktur konten, highlight karya, dan halaman kontak yang dibuat untuk mengubah audiens menjadi kolaborator.',
                    'result_label' => 'Content hub + personal profile',
                    'tags' => ['Portfolio', 'Content', 'Strategy'],
                    'sort_order' => 2,
                    'is_featured' => true,
                ],
            ]);

            $profile->processSteps()->delete();
            $profile->processSteps()->createMany([
                [
                    'step_number' => '01',
                    'title' => 'Discover',
                    'description' => 'Menggali profil, tujuan, audiens, keunikan, dan bentuk karya yang ingin ditonjolkan.',
                    'sort_order' => 1,
                ],
                [
                    'step_number' => '02',
                    'title' => 'Positioning',
                    'description' => 'Menyusun pesan utama, struktur halaman, dan angle komunikasi yang terasa natural.',
                    'sort_order' => 2,
                ],
                [
                    'step_number' => '03',
                    'title' => 'Build',
                    'description' => 'Mendesain dan membangun website responsif dengan pengalaman baca yang nyaman.',
                    'sort_order' => 3,
                ],
                [
                    'step_number' => '04',
                    'title' => 'Launch',
                    'description' => 'Menyiapkan halaman publik, CTA, dan fondasi CMS agar mudah diperbarui.',
                    'sort_order' => 4,
                ],
            ]);

            $profile->testimonials()->delete();
            $profile->testimonials()->create([
                'quote' => 'Profil yang baik membuat orang cepat mengerti siapa kamu, apa yang kamu kerjakan, dan kenapa mereka perlu bicara denganmu.',
                'description' => 'Gunakan halaman ini sebagai titik awal. Nama, foto, layanan, karya, dan kontak bisa disesuaikan setelah struktur utamanya siap.',
                'image_path' => 'assets/img/backgrounds/6.jpg',
                'sort_order' => 1,
            ]);

            $profile->socialLinks()->delete();
            $profile->socialLinks()->createMany([
                ['platform' => 'LinkedIn', 'url' => '#', 'sort_order' => 1],
                ['platform' => 'Instagram', 'url' => '#', 'sort_order' => 2],
                ['platform' => 'GitHub', 'url' => '#', 'sort_order' => 3],
            ]);
        });
    }
}
