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
        Schema::table('fascicolos', function (Blueprint $table) {
            //
            $table->foreign('id_busta')->references('id')->on('bustas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fascicolos', function (Blueprint $table) {
            //
        });
    }
};
