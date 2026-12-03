<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->unsignedInteger('duration_days');
            $table->unsignedInteger('duration_nights')->default(0);
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('quota')->nullable();
            $table->string('meeting_point')->nullable();
            $table->json('facilities')->nullable();
            $table->json('requirements')->nullable();
            $table->string('status')->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
