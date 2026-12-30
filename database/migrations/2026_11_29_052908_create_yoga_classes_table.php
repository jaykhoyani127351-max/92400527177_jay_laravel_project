<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('yoga_classes', function (Blueprint $table) {
            $table->id();
            $table->string('class_name', 120);
            $table->string('yoga_style', 80)->index();
            $table->string('instructor', 120)->index();
            $table->dateTime('scheduled_at')->index();
            $table->unsignedSmallInteger('duration_minutes');
            $table->unsignedSmallInteger('capacity');
            $table->decimal('fee', 8, 2)->default(0);
            $table->string('venue', 150);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('yoga_classes');
    }
};
