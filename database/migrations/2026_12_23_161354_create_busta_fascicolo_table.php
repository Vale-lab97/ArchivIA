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
        Schema::create('busta_fascicolo', function (Blueprint $table) {
            $table->foreignId('id_busta')->constrained('bustas')->cascadeOnDelete();
            $table->foreignId('id_fascicolo')->constrained('fascicolos')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('busta_fascicolo');
    }
};
