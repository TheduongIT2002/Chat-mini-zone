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
        Schema::table('posts', function (Blueprint $table) {
            $table->enum('visibility', ['private', 'followers', 'public'])->default('public')->after('post_type');
            $table->integer('comments_count')->default(0)->after('like_count');
            $table->integer('shares_count')->default(0)->after('comments_count');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['visibility', 'comments_count', 'shares_count']);
        });
    }
};
