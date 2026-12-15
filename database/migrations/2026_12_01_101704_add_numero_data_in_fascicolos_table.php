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
            $table->integer('numero')->after('id');
            $table->date('data')->after('numero');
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
