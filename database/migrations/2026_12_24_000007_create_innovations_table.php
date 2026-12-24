<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('innovations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('study_program_id')->nullable()->constrained('study_programs')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('inventors');
            $table->string('category');
            $table->string('ip_type')->index();
            $table->string('registration_number')->nullable();
            $table->string('ip_status')->default('draft')->index();
            $table->integer('year')->index();
            $table->text('summary');
            $table->longText('description');
            $table->string('image_path')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();

            $table->index(['is_published', 'ip_status']);
            $table->index(['is_published', 'is_featured']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('innovations');
    }
};
