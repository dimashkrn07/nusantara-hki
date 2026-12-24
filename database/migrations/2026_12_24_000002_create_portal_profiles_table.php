<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portal_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('unit_name');
            $table->string('institution');
            $table->string('address');
            $table->string('email');
            $table->string('phone');
            $table->string('hours');
            $table->string('leader_name');
            $table->string('leader_title');
            $table->text('welcome_short');
            $table->text('welcome_leader');
            $table->json('welcome_full');
            $table->text('vision');
            $table->json('missions');
            $table->json('duties');
            $table->json('service_flow');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portal_profiles');
    }
};
