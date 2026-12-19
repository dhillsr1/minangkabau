<?php

namespace Database\Seeders;

use App\Models\Culinary;
use App\Models\DesktopApp;
use App\Models\Destination;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class MinangkabauContentSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'Minangkabau',
            'tagline' => 'Ranah Minang dalam nuansa desktop',
            'home_intro' => 'Selamat datang di jendela budaya Minangkabau. Jelajahi adat, destinasi, dan kuliner khas Ranah Minang.',
            'about_title' => 'Tentang Minangkabau',
            'about_body' => "Minangkabau adalah kelompok etnis di Sumatera Barat yang dikenal dengan falsafah \"Adat basandi syarak, syarak basandi Kitabullah\". Rumah gadang, sistem kekerabatan matrilineal, dan tradisi merantau menjadi bagian penting dari identitasnya.",
            'contact_email' => 'halo@minangkabau.example',
            'contact_location' => 'Sumatera Barat, Indonesia',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        $destinations = [
            [
                'slug' => 'jam-gadang',
                'name' => 'Jam Gadang',
                'location' => 'Bukittinggi',
                'description' => 'Menara jam ikonik di jantung Bukittinggi, landmark yang menjadi saksi sejarah Ranah Minang.',
                'image' => 'jam-gadang',
                'sort_order' => 1,
                'is_visible' => true,
            ],
            [
                'slug' => 'ngarai-sianok',
                'name' => 'Ngarai Sianok',
                'location' => 'Bukittinggi',
                'description' => 'Lembah hijau yang memukau dengan tebing curam dan panorama alam Sumatera Barat.',
                'image' => 'ngarai-sianok',
                'sort_order' => 2,
                'is_visible' => true,
            ],
            [
                'slug' => 'istano-basa-pagaruyung',
                'name' => 'Istano Basa Pagaruyung',
                'location' => 'Tanah Datar',
                'description' => 'Replika istana kerajaan Pagaruyung yang megah dengan arsitektur rumah gadang khas Minangkabau.',
                'image' => 'pagaruyung',
                'sort_order' => 3,
                'is_visible' => true,
            ],
        ];

        foreach ($destinations as $destination) {
            Destination::query()->updateOrCreate(
                ['slug' => $destination['slug']],
                $destination
            );
        }

        $culinaries = [
            [
                'slug' => 'rendang',
                'name' => 'Rendang',
                'description' => 'Olahan daging dengan santan dan rempah yang dimasak lama hingga kering dan kaya rasa.',
                'image' => 'rendang',
                'sort_order' => 1,
                'is_visible' => true,
            ],
            [
                'slug' => 'sate-padang',
                'name' => 'Sate Padang',
                'description' => 'Sate dengan kuah kental berbumbu khas, disajikan dengan ketupat.',
                'image' => 'sate-padang',
                'sort_order' => 2,
                'is_visible' => true,
            ],
            [
                'slug' => 'dendeng-balado',
                'name' => 'Dendeng Balado',
                'description' => 'Irisan daging tipis yang digoreng garing lalu disiram sambal cabai merah.',
                'image' => 'dendeng-balado',
                'sort_order' => 3,
                'is_visible' => true,
            ],
        ];

        foreach ($culinaries as $culinary) {
            Culinary::query()->updateOrCreate(
                ['slug' => $culinary['slug']],
                $culinary
            );
        }

        $apps = [
            ['app_id' => 'home', 'title' => 'Home', 'icon' => 'home', 'url' => '/', 'sort_order' => 1, 'is_visible' => true],
            ['app_id' => 'about', 'title' => 'Adat', 'icon' => 'book-open', 'url' => '/about', 'sort_order' => 2, 'is_visible' => true],
            ['app_id' => 'destinations', 'title' => 'Wisata', 'icon' => 'map-pin', 'url' => '/destinations', 'sort_order' => 3, 'is_visible' => true],
            ['app_id' => 'culinary', 'title' => 'Kuliner', 'icon' => 'utensils', 'url' => '/culinary', 'sort_order' => 4, 'is_visible' => true],
            ['app_id' => 'contact', 'title' => 'Kontak', 'icon' => 'mail', 'url' => '/contact', 'sort_order' => 5, 'is_visible' => true],
        ];

        foreach ($apps as $app) {
            DesktopApp::query()->updateOrCreate(
                ['app_id' => $app['app_id']],
                $app
            );
        }
    }
}
