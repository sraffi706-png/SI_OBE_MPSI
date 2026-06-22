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
        Schema::create('cpl_bk_mappings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cpl_id')->constrained()->onDelete('cascade');
            $table->foreignId('bahan_kajian_id')->constrained()->onDelete('cascade');
            $table->unique(['cpl_id', 'bahan_kajian_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cpl_bk_mappings');
    }
};
