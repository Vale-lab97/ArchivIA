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
        Schema::table('documento_metadati', function (Blueprint $table) {
            //
            $table->foreignId('id_metadato')->after('id')->constrained('metadati');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documento_metadati', function (Blueprint $table) {
            //
        });
    }
};
