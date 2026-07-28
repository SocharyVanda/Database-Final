<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();

            // category: venue | catering | booth
            $table->string('category')->index();
            // type: Ballroom | Hotel | Garden | Restaurant | Photo Booth ...
            $table->string('type')->nullable();

            $table->string('name');
            $table->string('subtitle')->nullable();
            $table->string('location')->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->string('price_unit')->default('event'); // event | day | hour | person

            $table->decimal('rating', 3, 2)->default(4.9);
            $table->unsignedInteger('reviews_count')->default(0);

            $table->string('hero_image')->nullable();
            $table->json('gallery')->nullable();
            $table->json('tags')->nullable();
            $table->json('feature_cards')->nullable(); // [{title,image}]
            $table->json('menu_options')->nullable();  // for catering set menus / booth packages
            $table->text('description')->nullable();

            $table->boolean('featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
