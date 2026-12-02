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
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->nullable();
            $table->foreignId('state_id')->nullable();
            $table->foreignId('lga_id')->nullable();
            $table->string('name');
            $table->string('email')->unique();
            $table->boolean('status')->default(0);
            $table->string('tampan_id')->nullable();
            $table->string('phone')->nullable();
            $table->string('avatar')->nullable();
            $table->longText('biography')->nullable();
            $table->string('address')->nullable();
            $table->date('year_of_registration')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
