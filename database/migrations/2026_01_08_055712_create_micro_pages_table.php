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
        Schema::create('micro_pages', function (Blueprint $table) {
           $table->bigIncrements('mp_id');
            $table->unsignedBigInteger('page_section_id');
            $table->string('cta_key');
            $table->string('title');
            $table->string('slug')->unique();
            $table->json('content')->nullable();
            $table->integer('sort_order')->default(1);
            $table->boolean('status')->default(1);
            $table->timestamps();

            $table->foreign('page_section_id')
                ->references('ps_id')
                ->on('pagesections')   // ✅ CORRECT TABLE NAME
                ->onDelete('cascade');
                });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('micro_pages');
    }
};