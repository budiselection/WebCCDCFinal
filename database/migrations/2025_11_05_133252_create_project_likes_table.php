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
         Schema::create('project_likes', function (Blueprint $table) {
            $table->id();
            
            // Pastikan tipe data sama dengan users.id
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('achievement_id');
            
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
                  
            $table->foreign('achievement_id')
                  ->references('id')
                  ->on('achievements')
                  ->onDelete('cascade');
            
            // Prevent duplicate likes
            $table->unique(['user_id', 'achievement_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_likes');
    }
};