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
        Schema::create('arraunlariak', function (Blueprint $table) {
            $table->id();
            $table->string('izena');
            $table->string('abizenak');
            $table->string('lizentzia', 10)->unique();
            $table->date('jaiotze_data');
            $table->decimal('pisua', 5, 2);
            $table->string('aldea');
            $table->boolean('aktibo')->default(true);
            $table->string('argazkia')->nullable();
            $table->foreignId('kategoria_id')->constrained('kategoriak')->restrictOnDelete();
            $table->foreignId('kluba_id')->nullable()->constrained('klubak')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arraunlariak');
    }
};
