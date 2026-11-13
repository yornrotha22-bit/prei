<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The destinations table was created before these columns were added to the
     * original migration, so bring existing databases back in sync.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('destinations', 'best_months')) {
            Schema::table('destinations', function (Blueprint $table): void {
                $table->jsonb('best_months')->nullable();
            });
        }

        if (! Schema::hasColumn('destinations', 'status')) {
            Schema::table('destinations', function (Blueprint $table): void {
                $table->string('status')->default('draft');
            });
        }

        if (! Schema::hasColumn('destinations', 'published_at')) {
            Schema::table('destinations', function (Blueprint $table): void {
                $table->timestamp('published_at')->nullable();
            });
        }

        if (! Schema::hasColumn('destinations', 'views')) {
            Schema::table('destinations', function (Blueprint $table): void {
                $table->unsignedBigInteger('views')->default(0);
            });
        }

        if (! Schema::hasColumn('destinations', 'meta_title')) {
            Schema::table('destinations', function (Blueprint $table): void {
                $table->jsonb('meta_title')->nullable();
            });
        }

        if (! Schema::hasColumn('destinations', 'meta_description')) {
            Schema::table('destinations', function (Blueprint $table): void {
                $table->jsonb('meta_description')->nullable();
            });
        }

        if (! Schema::hasColumn('destinations', 'og_image')) {
            Schema::table('destinations', function (Blueprint $table): void {
                $table->string('og_image')->nullable();
            });
        }

        if (! Schema::hasColumn('destinations', 'sort_order')) {
            Schema::table('destinations', function (Blueprint $table): void {
                $table->unsignedSmallInteger('sort_order')->default(0);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('destinations', function (Blueprint $table): void {
            $table->dropColumn([
                'best_months',
                'status',
                'published_at',
                'views',
                'meta_title',
                'meta_description',
                'og_image',
                'sort_order',
            ]);
        });
    }
};
