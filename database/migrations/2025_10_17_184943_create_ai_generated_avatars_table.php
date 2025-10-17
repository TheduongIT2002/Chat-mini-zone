<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ai_generated_avatars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->text('prompt'); 
            $table->string('style')->nullable(); 
            $table->string('image_path'); 
            $table->string('model_used')->default('stabilityai/stable-diffusion-xl-base-1.0');
            $table->boolean('is_current_avatar')->default(false); 
            $table->integer('generation_time')->nullable(); 
            $table->timestamps();
            
            // Index for faster queries
            $table->index('user_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ai_generated_avatars');
    }
};
