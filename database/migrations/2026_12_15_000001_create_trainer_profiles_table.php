<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('trainer_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('specialization')->nullable();
            $table->unsignedSmallInteger('experience_years')->default(0);
            $table->string('certification')->nullable();
            $table->text('bio')->nullable();
            $table->string('availability_status')->default('available');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('trainer_profiles'); }
};
