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
    Schema::create('profiles', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade'); // Links to users table
        $table->text('bio')->nullable();
        $table->string('avatar_url')->nullable();
        $table->integer('total_reviews')->default(0);
        $table->integer('total_wishlist')->default(0);
        $table->integer('total_games_reviewed')->default(0);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('profiles');
}

};
