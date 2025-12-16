<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');   // pemilik foto
            $table->string('title')->nullable();     // judul foto
            $table->text('description')->nullable(); // deskripsi foto
            $table->string('image')->nullable();     // path foto, dibuat nullable
            $table->timestamps();

            // Relasi ke users
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};
