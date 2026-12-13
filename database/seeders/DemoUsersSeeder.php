<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\GymClass;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@readytoyoga.test'],
            [
                'name' => 'Admin Ready',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081200000001',
                'email_verified_at' => now(),
            ]
        );

        $trainer = User::updateOrCreate(
            ['email' => 'trainer@readytoyoga.test'],
            [
                'name' => 'Maya Pratiwi',
                'password' => Hash::make('password'),
                'role' => 'trainer',
                'phone' => '081200000002',
                'bio' => 'Instruktur yoga dengan spesialisasi Hatha dan Vinyasa.',
                'avatar' => 'images/yogacwe.jpeg',
                'email_verified_at' => now(),
            ]
        );

        $secondTrainer = User::updateOrCreate(
            ['email' => 'trainer2@readytoyoga.test'],
            [
                'name' => 'Dimas Saputra',
                'password' => Hash::make('password'),
                'role' => 'trainer',
                'phone' => '081200000004',
                'bio' => 'Instruktur strength dan conditioning bersertifikat.',
                'avatar' => 'images/yogacwo.jpeg',
                'email_verified_at' => now(),
            ]
        );

        $member = User::updateOrCreate(
            ['email' => 'member@readytoyoga.test'],
            [
                'name' => 'Rina Member',
                'password' => Hash::make('password'),
                'role' => 'member',
                'phone' => '081200000003',
                'email_verified_at' => now(),
            ]
        );

        $classes = collect([
            ['name' => 'Morning Flow Yoga', 'category' => 'Yoga', 'level' => 'Beginner', 'description' => 'Gerakan mengalir untuk membangun energi dan fokus di pagi hari.', 'duration' => 60, 'capacity' => 18],
            ['name' => 'Vinyasa Power', 'category' => 'Yoga', 'level' => 'Intermediate', 'description' => 'Latihan dinamis yang memperkuat tubuh dan meningkatkan stamina.', 'duration' => 75, 'capacity' => 16],
            ['name' => 'Strength & Conditioning', 'category' => 'Gym', 'level' => 'All Level', 'description' => 'Latihan kekuatan penuh dengan teknik yang aman dan terarah.', 'duration' => 60, 'capacity' => 12],
            ['name' => 'Gentle Yin', 'category' => 'Yoga', 'level' => 'Beginner', 'description' => 'Pose lembut dan meditasi untuk relaksasi mendalam.', 'duration' => 75, 'capacity' => 20],
        ])->map(fn (array $data) => GymClass::updateOrCreate(['name' => $data['name']], $data));

        $baseDate = now()->addDay()->setTime(7, 0);
        $schedules = collect();

        foreach ($classes as $index => $gymClass) {
            $schedule = Schedule::updateOrCreate(
                [
                    'gym_class_id' => $gymClass->id,
                    'starts_at' => $baseDate->copy()->addDays($index)->addHours($index % 2 ? 3 : 0),
                ],
                [
                    'trainer_id' => $index % 2 ? $secondTrainer->id : $trainer->id,
                    'ends_at' => $baseDate->copy()->addDays($index)->addHours($index % 2 ? 3 : 0)->addMinutes($gymClass->duration),
                    'location' => $index % 2 ? 'Studio 2' : 'Studio 1',
                    'capacity' => $gymClass->capacity,
                    'status' => 'scheduled',
                ]
            );
            $schedules->push($schedule);

            $secondSchedule = Schedule::updateOrCreate(
                [
                    'gym_class_id' => $gymClass->id,
                    'starts_at' => $baseDate->copy()->addDays($index + 4)->setTime($index % 2 ? 17 : 18, 30),
                ],
                [
                    'trainer_id' => $index % 2 ? $trainer->id : $secondTrainer->id,
                    'ends_at' => $baseDate->copy()->addDays($index + 4)->setTime($index % 2 ? 18 : 19, 30)->addMinutes($gymClass->duration),
                    'location' => $index % 2 ? 'Studio 1' : 'Studio 2',
                    'capacity' => $gymClass->capacity,
                    'status' => 'scheduled',
                ]
            );
            $schedules->push($secondSchedule);
        }

        Booking::updateOrCreate(
            [
                'user_id' => $member->id,
                'schedule_id' => $schedules->first()->id,
            ],
            [
                'status' => 'confirmed',
                'booked_at' => now(),
            ]
        );

        $admin->update(['is_active' => true]);
    }
}
