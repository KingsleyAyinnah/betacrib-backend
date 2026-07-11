<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenant_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('users')->onDelete('cascade');
            $table->string('phone');
            $table->decimal('punctuality_score', 3, 2)->default(5.00); // 1-5 scale
            $table->decimal('care_score', 3, 2)->default(5.00);        // 1-5 scale
            $table->decimal('trust_score', 3, 2)->default(5.00);       // 1-5 scale
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenant_scores');
    }
};
