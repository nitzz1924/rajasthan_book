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
        Schema::create('predictresults', function (Blueprint $table) {
            $table->id();
            $table->string('userid')->nullable();
            $table->string('gameid')->nullable();
            $table->string('panna')->nullable();
            $table->string('pair')->nullable();
            $table->string('single')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('predictresults');
    }
};
