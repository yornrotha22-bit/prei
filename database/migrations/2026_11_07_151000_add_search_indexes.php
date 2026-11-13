<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('destinations', function (Blueprint $table): void {
            $table->index(['status', 'is_featured'], 'destinations_status_featured_index');
        });

        Schema::table('posts', function (Blueprint $table): void {
            $table->index(['status', 'published_at'], 'posts_status_published_at_index');
        });

        Schema::table('events', function (Blueprint $table): void {
            $table->index('starts_at', 'events_starts_at_index');
        });

        Schema::table('contact_messages', function (Blueprint $table): void {
            $table->index('read_at', 'contact_messages_read_at_index');
        });

        Schema::table('categories', function (Blueprint $table): void {
            $table->index(['is_active', 'sort_order'], 'categories_active_sort_index');
        });

        if (DB::connection()->getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('CREATE EXTENSION IF NOT EXISTS pg_trgm');

        foreach ([
            "CREATE INDEX IF NOT EXISTS destinations_name_km_trgm_index ON destinations USING gin ((name->>'km') gin_trgm_ops)",
            "CREATE INDEX IF NOT EXISTS destinations_name_en_trgm_index ON destinations USING gin ((name->>'en') gin_trgm_ops)",
            "CREATE INDEX IF NOT EXISTS posts_title_km_trgm_index ON posts USING gin ((title->>'km') gin_trgm_ops)",
            "CREATE INDEX IF NOT EXISTS posts_title_en_trgm_index ON posts USING gin ((title->>'en') gin_trgm_ops)",
        ] as $statement) {
            DB::statement($statement);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'pgsql') {
            foreach ([
                'destinations_name_km_trgm_index',
                'destinations_name_en_trgm_index',
                'posts_title_km_trgm_index',
                'posts_title_en_trgm_index',
            ] as $index) {
                DB::statement("DROP INDEX IF EXISTS {$index}");
            }
        }

        Schema::table('categories', function (Blueprint $table): void {
            $table->dropIndex('categories_active_sort_index');
        });

        Schema::table('contact_messages', function (Blueprint $table): void {
            $table->dropIndex('contact_messages_read_at_index');
        });

        Schema::table('events', function (Blueprint $table): void {
            $table->dropIndex('events_starts_at_index');
        });

        Schema::table('posts', function (Blueprint $table): void {
            $table->dropIndex('posts_status_published_at_index');
        });

        Schema::table('destinations', function (Blueprint $table): void {
            $table->dropIndex('destinations_status_featured_index');
        });
    }
};
