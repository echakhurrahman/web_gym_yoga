<?php

namespace Database\Seeders;

use App\Models\MembershipPlan;
use Illuminate\Database\Seeder;

class MembershipPlanSeeder extends Seeder
{
    public function run(): void
    {
        if (MembershipPlan::query()->exists()) {
            return;
        }

        MembershipPlan::insert([
            [
                'name' => 'Beginner',
                'duration_days' => 30,
                'schedule_time' => '07:00:00',
                'price' => 250000,
                'description' => 'Paket pengenalan untuk membangun kebiasaan latihan dengan pendampingan dasar.',
                'features' => json_encode(['8 sesi kelas per bulan', 'Kelas level pemula', 'Konsultasi awal dengan trainer', 'Akses matras studio']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Classic',
                'duration_days' => 30,
                'schedule_time' => '07:00:00',
                'price' => 450000,
                'description' => 'Pilihan seimbang untuk latihan rutin dengan variasi kelas dan evaluasi berkala.',
                'features' => json_encode(['16 sesi kelas per bulan', 'Akses kelas Beginner dan Intermediate', 'Evaluasi progres bulanan', 'Akses matras dan alat latihan dasar']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Premium',
                'duration_days' => 30,
                'schedule_time' => '06:00:00',
                'price' => 750000,
                'description' => 'Paket intensif dengan akses kelas lebih luas dan sesi konsultasi privat.',
                'features' => json_encode(['Kelas tanpa batas selama masa aktif', 'Akses semua level kelas', '2 sesi konsultasi privat per bulan', 'Evaluasi progres dan rekomendasi latihan', 'Akses seluruh perlengkapan studio']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
