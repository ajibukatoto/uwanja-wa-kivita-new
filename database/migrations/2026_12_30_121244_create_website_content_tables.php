
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // EVENTS
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('featured_image')->nullable();
            $table->string('location')->nullable();
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->string('status')->default('draft')->index();
            $table->string('seo_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // FIGHTERS
        Schema::create('fighters', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('slug')->unique();
            $table->string('nickname')->nullable();
            $table->string('profile_image')->nullable();
            $table->string('nationality')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->unsignedSmallInteger('height_cm')->nullable();
            $table->unsignedSmallInteger('weight_kg')->nullable();
            $table->string('boxing_category')->nullable();
            $table->string('stance')->nullable();
            $table->unsignedInteger('wins')->default(0);
            $table->unsignedInteger('losses')->default(0);
            $table->unsignedInteger('draws')->default(0);
            $table->longText('biography')->nullable();
            $table->string('status')->default('draft')->index();
            $table->string('seo_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // GYM PROGRAMS
        Schema::create('gym_programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('featured_image')->nullable();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->string('schedule')->nullable();
            $table->string('duration')->nullable();
            $table->string('coach_name')->nullable();
            $table->string('status')->default('draft')->index();
            $table->string('seo_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // FIGHTS
        Schema::create('fights', function (Blueprint $table) {
            $table->id();
            $table->string('fight_title')->nullable();
            $table->foreignId('fighter_one_id')
                ->constrained('fighters')->restrictOnDelete();
            $table->foreignId('fighter_two_id')
                ->constrained('fighters')->restrictOnDelete();
            $table->foreignId('event_id')
                ->nullable()->constrained('events')->nullOnDelete();
            $table->dateTime('fight_date')->nullable();
            $table->string('venue')->nullable();
            $table->string('weight_category')->nullable();
            $table->unsignedSmallInteger('number_of_rounds')->nullable();
            $table->string('fight_type')->nullable();
            $table->string('status')->default('upcoming')->index();
            $table->foreignId('winner_id')
                ->nullable()->constrained('fighters')->nullOnDelete();
            $table->string('result_method')->nullable();
            $table->unsignedSmallInteger('result_round')->nullable();
            $table->text('result_description')->nullable();
            $table->string('poster_image')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // NEWS
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('featured_image')->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('content');
            $table->string('status')->default('draft')->index();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('author_id')
                ->nullable()->constrained('users')->nullOnDelete();
            $table->string('seo_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // GALLERY
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('media_type')->default('image');
            $table->string('file_path')->nullable();
            $table->string('video_url')->nullable();
            $table->text('caption')->nullable();
            $table->string('category')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('status')->default('draft')->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        // SOCIAL MEDIA
        Schema::create('social_media_links', function (Blueprint $table) {
            $table->id();
            $table->string('platform');
            $table->string('url');
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // TESTIMONIALS
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('person_name');
            $table->string('role_or_program')->nullable();
            $table->string('profile_image')->nullable();
            $table->text('testimonial');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->string('status')->default('draft')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        // CONTACT MESSAGES
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subject')->nullable();
            $table->longText('message');
            $table->string('status')->default('unread')->index();
            $table->text('admin_notes')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        // PAGES
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('content')->nullable();
            $table->string('featured_image')->nullable();
            $table->string('status')->default('draft')->index();
            $table->string('seo_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // WEBSITE SETTINGS
        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();
            $table->string('setting_key')->unique();
            $table->longText('setting_value')->nullable();
            $table->string('setting_group')->default('general');
            $table->timestamps();
        });

        // ADMIN ACTIVITY LOGS
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->nullable()->constrained('users')->nullOnDelete();
            $table->string('action');
            $table->string('module')->nullable()->index();
            $table->string('record_type')->nullable();
            $table->unsignedBigInteger('record_id')->nullable();
            $table->text('description')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('website_settings');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('social_media_links');
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('news');
        Schema::dropIfExists('fights');
        Schema::dropIfExists('gym_programs');
        Schema::dropIfExists('fighters');
        Schema::dropIfExists('events');
    }
};
