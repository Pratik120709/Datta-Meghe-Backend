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
         Schema::create('announcements_bulletins', function (Blueprint $table) {
            $table->id();
            $table->enum('page_type', ['announcements', 'bulletins']);
            $table->string('category');
            $table->string('pdf');
            $table->string('title');
            $table->foreignId('page_id')->constrained('pages')->onDelete('cascade');
            $table->date('date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements_bulletins');
    }
};