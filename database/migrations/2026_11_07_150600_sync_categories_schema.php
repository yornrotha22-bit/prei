<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The categories table was created before the color column was added to the
     * original migration, so bring existing databases back in sync.
     */
    public function up(): void
    {
        if (Schema::hasColumn('categories', 'color')) {
            return;
        }

        Schema::table('categories', function (Blueprint $table): void {
            $table->string('color', 7)->default('#1F4D3A');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('categories', 'color')) {
            return;
        }

        Schema::table('categories', function (Blueprint $table): void {
            $table->dropColumn('color');
        });
    }
};
