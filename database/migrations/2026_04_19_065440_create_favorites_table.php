<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('spot_id');
            $table->string('name');
            $table->string('location');
            $table->string('type');
            $table->timestamps();

            $table->unique(['user_id', 'spot_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};