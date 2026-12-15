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
        Schema::create('metadati', function (Blueprint $table) {
            $table->id();
            $table->string('scope');
            $table->string('group');
            $table->string('name');
            $table->string('label');
            $table->text('data_type');
            $table->boolean('is_mandatory');
            $table->text('mandatory_condition')->nullable();
            $table->json('allowed_values')->nullable();
            $table->string('description');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    
    }
};
