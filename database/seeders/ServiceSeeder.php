<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Digital Marketing',
                'slug' => 'digital-marketing',
                'short_description' => 'Strategi pemasaran digital untuk meningkatkan jangkauan dan pertumbuhan bisnis.',
                'description' => 'Membantu bisnis menjangkau target pasar yang tepat melalui strategi pemasaran digital yang terencana dan terukur.',
                'display_type' => 'carousel',
                'is_featured' => true,
                'show_in_footer' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Branding & Identity',
                'slug' => 'branding-identity',
                'short_description' => 'Membangun identitas merek yang kuat, konsisten, dan mudah dikenali.',
                'description' => 'Menciptakan identitas visual dan karakter merek agar bisnis memiliki citra yang profesional dan berbeda.',
                'display_type' => 'floating',
                'is_featured' => true,
                'show_in_footer' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Content Production',
                'slug' => 'content-production',
                'short_description' => 'Produksi konten kreatif untuk kebutuhan promosi dan komunikasi bisnis.',
                'description' => 'Menyediakan produksi konten visual dan digital yang menarik untuk membantu menyampaikan pesan merek.',
                'display_type' => 'scrolling',
                'is_featured' => true,
                'show_in_footer' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Website Development',
                'slug' => 'website-development',
                'short_description' => 'Pembuatan website profesional sesuai kebutuhan dan karakter bisnis.',
                'description' => 'Mengembangkan website yang responsif, fungsional, dan mudah digunakan untuk mendukung kebutuhan digital bisnis.',
                'display_type' => 'scrolling',
                'is_featured' => false,
                'show_in_footer' => true,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Social Media Management',
                'slug' => 'social-media-management',
                'short_description' => 'Pengelolaan media sosial untuk membangun interaksi dan kehadiran merek.',
                'description' => 'Mengelola akun media sosial melalui perencanaan konten, pengaturan jadwal publikasi, dan pemantauan interaksi.',
                'display_type' => 'floating',
                'is_featured' => false,
                'show_in_footer' => true,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Campaign & Ads Management',
                'slug' => 'campaign-ads-management',
                'short_description' => 'Perencanaan dan pengelolaan kampanye iklan digital yang terarah.',
                'description' => 'Membantu merencanakan, menjalankan, dan mengevaluasi kampanye iklan digital sesuai tujuan pemasaran bisnis.',
                'display_type' => 'carousel',
                'is_featured' => false,
                'show_in_footer' => true,
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }
    }
}
