<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin user
        User::factory()->create([
            'name'     => 'Admin YZ Studio',
            'email'    => 'admin@yzstudio.com',
            'password' => bcrypt('password'),
            'role'     => 'admin',
        ]);

        // Sample portfolios
        \App\Models\Portfolio::insert([
            [
                'title'        => 'Website E-Commerce Toko Baju',
                'description'  => 'Toko online fashion dengan fitur keranjang belanja, payment gateway, dan manajemen stok.',
                'image'        => null,
                'demo_link'    => 'https://example.com',
                'technologies' => json_encode(['Laravel', 'React', 'MySQL', 'Midtrans']),
                'date'         => '2025-01-15',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'title'        => 'Sistem Manajemen Sekolah',
                'description'  => 'Aplikasi web untuk pengelolaan data siswa, guru, jadwal, dan nilai akademik.',
                'image'        => null,
                'demo_link'    => null,
                'technologies' => json_encode(['Laravel', 'Inertia.js', 'Vue.js', 'MySQL']),
                'date'         => '2025-03-10',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);

        // Sample services
        \App\Models\Service::insert([
            [
                'title'       => 'Pembuatan Website Company Profile',
                'description' => 'Website profesional untuk menampilkan profil perusahaan, layanan, dan portofolio bisnis Anda.',
                'icon'        => '🌐',
                'price'       => 1500000,
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => 'Aplikasi Web Custom',
                'description' => 'Pengembangan aplikasi web sesuai kebutuhan bisnis dengan teknologi modern dan skalabel.',
                'icon'        => '⚙️',
                'price'       => 5000000,
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'title'       => 'Maintenance & Support',
                'description' => 'Pemeliharaan dan dukungan teknis untuk aplikasi web yang sudah berjalan.',
                'icon'        => '🛠️',
                'price'       => 500000,
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
