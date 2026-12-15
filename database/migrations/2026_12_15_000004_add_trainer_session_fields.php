<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('attendance_status')->nullable()->after('status');
        });

        Schema::table('schedules', function (Blueprint $table) {
            $table->text('session_focus')->nullable()->after('status');
            $table->text('equipment_required')->nullable()->after('session_focus');
        });

        Schema::table('trainer_reviews', function (Blueprint $table) {
            $table->foreignId('schedule_id')->nullable()->after('member_id')->constrained()->nullOnDelete();
        });

        DB::table('trainer_profiles')->where('availability_status', 'busy')->update(['availability_status' => 'full']);
        DB::table('trainer_profiles')->where('availability_status', 'unavailable')->update(['availability_status' => 'leave']);
    }

    public function down(): void
    {
        Schema::table('trainer_reviews', function (Blueprint $table) {
            $table->dropConstrainedForeignId('schedule_id');
        });
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropColumn(['session_focus', 'equipment_required']);
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('attendance_status');
        });
    }
};
