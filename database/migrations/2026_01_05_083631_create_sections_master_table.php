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
        Schema::create('sections_master', function (Blueprint $table) {
            $table->bigIncrements('sec_id'); 
            $table->string('section_name');
            $table->string('section_key')->unique();
            $table->json('form_schema')->nullable();
            $table->string('view_file')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sections_master');
    }
};