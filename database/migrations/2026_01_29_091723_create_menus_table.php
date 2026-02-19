<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id(); // bar_id (AUTO INCREMENT PRIMARY KEY)

            $table->enum('bar_type', ['Header', 'Footer'])->nullable();

            $table->string('title', 2000)->nullable();

            $table->string('link_type', 30)->nullable();

            $table->unsignedBigInteger('page_id')->nullable();

            $table->string('section_id', 20)->nullable();

            $table->string('custom_url', 100)->nullable();

            $table->enum('position', ['Top', 'Main', 'Footer', 'Bottom', 'Logo'])->nullable();

            $table->string('parent_menu')->nullable();

            $table->enum('campus_type', ['MAIN', 'OFF', 'NONE'])->nullable();

            $table->string('icon', 100)->nullable();

            $table->string('image', 100)->nullable();

            $table->string('description', 2000)->nullable();

            $table->integer('sort_order')->nullable();

            $table->unsignedBigInteger('micro_page_id')->nullable();

            $table->enum('column_position', ['COL1', 'COL2', 'COL3', 'COL4', 'Bottom'])->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};