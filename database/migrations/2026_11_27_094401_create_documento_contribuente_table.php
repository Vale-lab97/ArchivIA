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
        //
        Schema::create('documento_contribuente', function (Blueprint $table) {
            $table->foreignId('id_documento')->constrained('documentos')->cascadeOnDelete();
            $table->foreignId('id_contribuente')->constrained('contribuentes')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
       
    }
};
