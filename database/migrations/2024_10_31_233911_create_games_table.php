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
        Schema::create('games', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('title');
            $table->smallInteger('year');
            $table->string('company');
            $table->string('description');
            $table->unsignedBigInteger('user_id'); // Foreign key column referencing users.id
            $table->timestamps();

            // Add the foreign key constraint
            $table->foreign('user_id')
                  ->references('id') // Reference the id column in users
                  ->on('users')
                  ->onDelete('cascade'); // Delete games when the user is deleted
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
