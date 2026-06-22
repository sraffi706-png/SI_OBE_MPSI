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
        Schema::create('cpl_pl_mappings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cpl_id')->constrained()->onDelete('cascade');
            $table->foreignId('profil_lulusan_id')->constrained()->onDelete('cascade');
            $table->decimal('bobot', 5, 2)->default(0);
            $table->timestamps();
            
            $table->unique(['cpl_id', 'profil_lulusan_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cpl_pl_mappings');
    }
};
