<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            ALTER TABLE pages
            MODIFY page_type
            ENUM('institute', 'non_institute', 'none', 'independent_pages')
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       DB::statement("
            ALTER TABLE pages
            MODIFY page_type
            ENUM('institute', 'non_institute', 'none')
        ");
    }
};
