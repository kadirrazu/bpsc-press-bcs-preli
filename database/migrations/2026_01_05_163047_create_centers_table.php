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
        Schema::create('centers', function (Blueprint $table) {
            $table->id();
            $table->string('center_code');
            $table->string('center_name');
            $table->string('building')->nullable();
            $table->string('room_no')->nullable();
            $table->string('start_reg')->nullable();
            $table->string('end_reg')->nullable();
            $table->integer('number_of_candidate');
            $table->boolean('printed')->default(0);
            $table->string('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('centers');
    }
};
