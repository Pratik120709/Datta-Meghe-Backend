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
        Schema::create('pagesections', function (Blueprint $table) {
            $table->bigIncrements('ps_id'); 
            $table->foreignId('page_id')->constrained('pages')->onDelete('cascade');
            $table->string('section_key');
            $table->json('section_content');
            $table->integer('sort_order')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagesections');
    }
};