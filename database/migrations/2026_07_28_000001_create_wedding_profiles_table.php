<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wedding_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();

            // Step 1 — Couple's name + date
            $table->string('partner_one_name')->nullable();
            $table->string('partner_two_name')->nullable();
            $table->string('planned_year')->nullable();

            // Step 2 — Guest list
            $table->unsignedInteger('expected_guests')->nullable();
            $table->string('layout_priority')->nullable();
            $table->string('vibe_preference')->nullable();
            $table->unsignedBigInteger('selected_listing_id')->nullable();

            // Step 3 — Vibe & aesthetic
            $table->json('style_tags')->nullable();

            // Step 4 — Guest breakdown + budget
            $table->unsignedInteger('adult_guests')->nullable();
            $table->unsignedInteger('children_guests')->nullable();
            $table->unsignedInteger('vip_guests')->nullable();
            $table->unsignedInteger('budget_min')->nullable();
            $table->unsignedInteger('budget_max')->nullable();

            // Wizard progress
            $table->unsignedTinyInteger('current_step')->default(1);
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wedding_profiles');
    }
};
