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
        if (!Schema::hasColumn('micro_pages', 'cta_key')) {
            Schema::table('micro_pages', function (Blueprint $table) {
                $table->string('cta_key')->nullable()->after('page_slug');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('micro_pages', 'cta_key')) {
            Schema::table('micro_pages', function (Blueprint $table) {
                $table->dropColumn('cta_key');
            });
        }
    }
};
