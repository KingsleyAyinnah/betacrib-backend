<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('landlord_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('agent_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('title');
            $table->text('description');
            $table->string('address');
            $table->string('city');
            $table->string('state');
            $table->double('geo_lat')->nullable();
            $table->double('geo_lng')->nullable();
            $table->decimal('rent_amount', 15, 2);
            $table->decimal('caution_deposit', 15, 2)->default(0.00);
            $table->decimal('agent_fee_percent', 5, 2)->default(0.00);
            $table->string('property_type'); // apartment, house, condo, shared
            $table->string('status')->default('active'); // pending, active, rented, suspended
            $table->integer('verified_score')->default(0); // overall trust score of property
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
