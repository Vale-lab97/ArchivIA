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
        Schema::table('bustas', function (Blueprint $table) {
            //
            $table->dropForeign(['id_fascicolo']);
            $table->dropColumn('id_fascicolo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bustas', function (Blueprint $table) {
            //
            $table->foreignId('id_fascicolo')->nullable()->constrained('fascicolo');
        });
    }
};
