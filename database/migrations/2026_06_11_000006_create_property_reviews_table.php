<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('property_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
            $table->foreignId('tenant_id')->constrained('users')->onDelete('cascade');
            $table->integer('rating_overall');
            $table->integer('rating_light'); // power stability (1-5)
            $table->integer('rating_water'); // water availability (1-5)
            $table->integer('rating_security'); // security state (1-5)
            $table->integer('rating_maintenance'); // response speed/care (1-5)
            $table->text('comment')->nullable();
            $table->boolean('is_verified')->default(false); // review is verified based on actual lease history
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('property_reviews');
    }
};
