<?php

namespace Tests\Feature;

use App\Models\GymClass;
use App\Models\Booking;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GymManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_landing_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Ready to Yoga');
    }

    public function test_member_can_register_and_reach_dashboard(): void
    {
        $this->post('/register', [
            'name' => 'Member Baru',
            'email' => 'new.member@example.test',
            'phone' => '08123456789',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
            ->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', [
            'email' => 'new.member@example.test',
            'role' => 'member',
        ]);
    }

    public function test_role_middleware_blocks_trainer_from_admin_pages(): void
    {
        $trainer = User::factory()->create(['role' => 'trainer']);

        $this->actingAs($trainer)
            ->get('/admin/classes')
            ->assertForbidden();
    }

    public function test_member_can_book_an_available_schedule(): void
    {
        $member = User::factory()->create(['role' => 'member']);
        $trainer = User::factory()->create(['role' => 'trainer']);
        $gymClass = GymClass::create([
            'name' => 'Morning Flow',
            'category' => 'Yoga',
            'level' => 'Beginner',
            'duration' => 60,
            'capacity' => 20,
        ]);
        $schedule = Schedule::create([
            'gym_class_id' => $gymClass->id,
            'trainer_id' => $trainer->id,
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDay()->addHour(),
            'location' => 'Studio 1',
            'capacity' => 20,
            'status' => 'scheduled',
        ]);

        $this->actingAs($member)
            ->post("/member/schedule/{$schedule->id}/book")
            ->assertRedirect('/member/history');

        $this->assertDatabaseHas('bookings', [
            'user_id' => $member->id,
            'schedule_id' => $schedule->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_member_cannot_book_the_same_schedule_twice(): void
    {
        $member = User::factory()->create(['role' => 'member']);
        $trainer = User::factory()->create(['role' => 'trainer']);
        $gymClass = GymClass::create([
            'name' => 'Vinyasa',
            'category' => 'Yoga',
            'level' => 'Intermediate',
            'duration' => 60,
            'capacity' => 10,
        ]);
        $schedule = Schedule::create([
            'gym_class_id' => $gymClass->id,
            'trainer_id' => $trainer->id,
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDay()->addHour(),
            'location' => 'Studio 1',
            'capacity' => 10,
            'status' => 'scheduled',
        ]);

        $this->actingAs($member)
            ->post("/member/schedule/{$schedule->id}/book")
            ->assertRedirect('/member/history');

        $this->actingAs($member)
            ->from('/schedules')
            ->post("/member/schedule/{$schedule->id}/book")
            ->assertRedirect('/schedules')
            ->assertSessionHasErrors('booking');

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_member_cannot_book_a_full_schedule(): void
    {
        $member = User::factory()->create(['role' => 'member']);
        $trainer = User::factory()->create(['role' => 'trainer']);
        $gymClass = GymClass::create([
            'name' => 'Strength',
            'category' => 'Gym',
            'level' => 'All Level',
            'duration' => 60,
            'capacity' => 1,
        ]);
        $schedule = Schedule::create([
            'gym_class_id' => $gymClass->id,
            'trainer_id' => $trainer->id,
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDay()->addHour(),
            'location' => 'Studio 2',
            'capacity' => 1,
            'status' => 'scheduled',
        ]);
        Booking::create([
            'user_id' => User::factory()->create(['role' => 'member'])->id,
            'schedule_id' => $schedule->id,
            'status' => 'confirmed',
            'booked_at' => now(),
        ]);

        $this->actingAs($member)
            ->from('/schedules')
            ->post("/member/schedule/{$schedule->id}/book")
            ->assertRedirect('/schedules')
            ->assertSessionHasErrors('booking');

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_member_can_cancel_future_booking_and_restore_capacity(): void
    {
        $member = User::factory()->create(['role' => 'member']);
        $trainer = User::factory()->create(['role' => 'trainer']);
        $gymClass = GymClass::create([
            'name' => 'Gentle Yin',
            'category' => 'Yoga',
            'level' => 'Beginner',
            'duration' => 75,
            'capacity' => 10,
        ]);
        $schedule = Schedule::create([
            'gym_class_id' => $gymClass->id,
            'trainer_id' => $trainer->id,
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDay()->addHours(2),
            'location' => 'Studio 1',
            'capacity' => 10,
            'status' => 'scheduled',
        ]);
        $booking = Booking::create([
            'user_id' => $member->id,
            'schedule_id' => $schedule->id,
            'status' => 'confirmed',
            'booked_at' => now(),
        ]);

        $this->actingAs($member)
            ->patch("/member/bookings/{$booking->id}/cancel")
            ->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'cancelled',
        ]);
        $this->assertSame(10, $schedule->fresh()->available_slots);
    }

    public function test_member_schedule_page_filters_by_category_and_date(): void
    {
        $member = User::factory()->create(['role' => 'member']);
        $trainer = User::factory()->create(['role' => 'trainer']);
        $gymClass = GymClass::create([
            'name' => 'Yoga Filter',
            'category' => 'Yoga',
            'level' => 'Beginner',
            'duration' => 60,
            'capacity' => 10,
        ]);
        Schedule::create([
            'gym_class_id' => $gymClass->id,
            'trainer_id' => $trainer->id,
            'starts_at' => now()->addDays(2)->setTime(8, 0),
            'ends_at' => now()->addDays(2)->setTime(9, 0),
            'location' => 'Studio 1',
            'capacity' => 10,
            'status' => 'scheduled',
        ]);

        $this->actingAs($member)
            ->get('/schedules?category=Yoga&date=' . now()->addDays(2)->toDateString())
            ->assertOk()
            ->assertSee('Yoga Filter');
    }
}
