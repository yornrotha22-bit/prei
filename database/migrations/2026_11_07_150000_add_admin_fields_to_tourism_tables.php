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
        Schema::table('trails', function (Blueprint $table): void {
            $table->string('cover_image')->nullable();
            $table->jsonb('packing_list')->nullable();
            $table->string('status')->default('draft');
            $table->softDeletes();
        });

        Schema::table('activities', function (Blueprint $table): void {
            $table->decimal('price_from', 10, 2)->nullable();
            $table->decimal('price_to', 10, 2)->nullable();
            $table->string('phone')->nullable();
            $table->string('telegram')->nullable();
            $table->string('facebook')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
        });

        Schema::table('accommodations', function (Blueprint $table): void {
            $table->decimal('price_to', 10, 2)->nullable();
            $table->string('telegram')->nullable();
            $table->string('facebook')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->jsonb('images')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
        });

        Schema::table('restaurants', function (Blueprint $table): void {
            $table->decimal('price_from', 10, 2)->nullable();
            $table->decimal('price_to', 10, 2)->nullable();
            $table->string('telegram')->nullable();
            $table->string('facebook')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->jsonb('images')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
        });

        Schema::table('itineraries', function (Blueprint $table): void {
            $table->string('type')->nullable();
            $table->softDeletes();
        });

        Schema::table('itinerary_days', function (Blueprint $table): void {
            $table->foreignId('destination_id')->nullable()->constrained()->nullOnDelete();
            $table->string('time')->nullable();
            $table->string('icon')->nullable();
        });

        Schema::table('posts', function (Blueprint $table): void {
            $table->jsonb('tags')->nullable();
            $table->string('status')->default('draft');
            $table->boolean('is_published')->default(false);
            $table->jsonb('meta_title')->nullable();
            $table->jsonb('meta_description')->nullable();
            $table->string('og_image')->nullable();
            $table->unsignedBigInteger('views')->default(0);
        });

        Schema::table('events', function (Blueprint $table): void {
            $table->string('status')->default('draft');
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
        });

        Schema::table('faqs', function (Blueprint $table): void {
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
        });

        Schema::table('galleries', function (Blueprint $table): void {
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
        });

        Schema::table('contact_messages', function (Blueprint $table): void {
            $table->string('phone')->nullable();
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('is_active')->default(true);
            $table->string('avatar')->nullable();
            $table->timestamp('last_login_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['is_active', 'avatar', 'last_login_at']);
        });

        Schema::table('contact_messages', function (Blueprint $table): void {
            $table->dropColumn('phone');
        });

        Schema::table('galleries', function (Blueprint $table): void {
            $table->dropSoftDeletes();
            $table->dropColumn('is_active');
        });

        Schema::table('faqs', function (Blueprint $table): void {
            $table->dropSoftDeletes();
            $table->dropColumn('is_active');
        });

        Schema::table('events', function (Blueprint $table): void {
            $table->dropSoftDeletes();
            $table->dropColumn(['status', 'is_active']);
        });

        Schema::table('posts', function (Blueprint $table): void {
            $table->dropColumn(['tags', 'status', 'is_published', 'meta_title', 'meta_description', 'og_image', 'views']);
        });

        Schema::table('itinerary_days', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('destination_id');
            $table->dropColumn(['time', 'icon']);
        });

        Schema::table('itineraries', function (Blueprint $table): void {
            $table->dropSoftDeletes();
            $table->dropColumn('type');
        });

        Schema::table('restaurants', function (Blueprint $table): void {
            $table->dropSoftDeletes();
            $table->dropColumn(['price_from', 'price_to', 'telegram', 'facebook', 'latitude', 'longitude', 'images', 'is_active']);
        });

        Schema::table('accommodations', function (Blueprint $table): void {
            $table->dropSoftDeletes();
            $table->dropColumn(['price_to', 'telegram', 'facebook', 'latitude', 'longitude', 'images', 'is_active']);
        });

        Schema::table('activities', function (Blueprint $table): void {
            $table->dropSoftDeletes();
            $table->dropColumn(['price_from', 'price_to', 'phone', 'telegram', 'facebook', 'latitude', 'longitude', 'image', 'is_active']);
        });

        Schema::table('trails', function (Blueprint $table): void {
            $table->dropSoftDeletes();
            $table->dropColumn(['cover_image', 'packing_list', 'status']);
        });
    }
};
