<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('display_name');
            $table->string('title_en');
            $table->string('title_id');
            $table->string('location')->nullable();
            $table->string('email')->nullable();
            $table->string('github_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->text('summary_en')->nullable();
            $table->text('summary_id')->nullable();
            $table->text('bio_en')->nullable();
            $table->text('bio_id')->nullable();
            $table->text('values_en')->nullable();
            $table->text('values_id')->nullable();
            $table->string('portrait_path')->nullable();
            $table->string('availability_text_en')->nullable();
            $table->string('availability_text_id')->nullable();
            $table->boolean('show_availability')->default(false);
            $table->timestamps();
        });

        Schema::create('hero_sections', function (Blueprint $table) {
            $table->id();
            $table->string('first_line');
            $table->string('second_line');
            $table->string('statement_en');
            $table->string('statement_id');
            $table->text('sub_statement_en')->nullable();
            $table->text('sub_statement_id')->nullable();
            $table->string('cta_label_en')->default('Explore Work');
            $table->string('cta_label_id')->default('Lihat Karya');
            $table->string('portrait_path')->nullable();
            $table->string('meta_left')->nullable();
            $table->string('meta_right')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('company');
            $table->string('position_en');
            $table->string('position_id');
            $table->string('employment_type')->default('full_time'); // full_time, freelance, personal, learning
            $table->string('employment_status')->default('verified'); // verified, former, current
            $table->string('location')->nullable();
            $table->string('start_date')->nullable();
            $table->string('end_date')->nullable();
            $table->boolean('is_current')->default(false);
            $table->text('summary_en')->nullable();
            $table->text('summary_id')->nullable();
            $table->string('technologies')->nullable();
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'display_order']);
        });

        Schema::create('experience_responsibilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('experience_id')->constrained()->cascadeOnDelete();
            $table->string('category')->nullable();
            $table->text('description_en');
            $table->text('description_id');
            $table->unsignedInteger('display_order')->default(0);
            $table->timestamps();
        });

        Schema::create('skill_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name_en');
            $table->string('name_id');
            $table->string('slug')->unique();
            $table->text('description_en')->nullable();
            $table->text('description_id')->nullable();
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skill_category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('proficiency_note_en')->nullable();
            $table->string('proficiency_note_id')->nullable();
            $table->boolean('is_verified')->default(true);
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('project_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name_en');
            $table->string('name_id');
            $table->string('slug')->unique();
            $table->unsignedInteger('display_order')->default(0);
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title_en');
            $table->string('title_id');
            $table->string('slug')->unique();
            $table->text('short_description_en');
            $table->text('short_description_id');
            $table->text('overview_en')->nullable();
            $table->text('overview_id')->nullable();
            $table->text('problem_statement_en')->nullable();
            $table->text('problem_statement_id')->nullable();
            $table->string('role_en')->nullable();
            $table->string('role_id')->nullable();
            $table->text('technical_approach_en')->nullable();
            $table->text('technical_approach_id')->nullable();
            $table->text('challenges_en')->nullable();
            $table->text('challenges_id')->nullable();
            $table->text('solutions_en')->nullable();
            $table->text('solutions_id')->nullable();
            $table->text('testing_validation_en')->nullable();
            $table->text('testing_validation_id')->nullable();
            $table->text('outcomes_en')->nullable();
            $table->text('outcomes_id')->nullable();
            $table->string('technology_stack')->nullable();
            $table->string('status')->default('completed'); // completed, in_development, maintenance
            $table->string('start_date')->nullable();
            $table->string('end_date')->nullable();
            $table->string('repository_url')->nullable();
            $table->string('live_url')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('layout_variant')->default('standard'); // featured_large, featured_offset, featured_wide, standard
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('display_order')->default(0);
            $table->string('seo_title')->nullable();
            $table->string('seo_description')->nullable();
            $table->timestamps();

            $table->index(['is_published', 'is_featured', 'display_order']);
        });

        Schema::create('project_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('image_path');
            $table->string('caption_en')->nullable();
            $table->string('caption_id')->nullable();
            $table->string('aspect_ratio')->default('16:10');
            $table->unsignedInteger('display_order')->default(0);
            $table->timestamps();
        });

        Schema::create('educations', function (Blueprint $table) {
            $table->id();
            $table->string('institution');
            $table->string('degree_en');
            $table->string('degree_id');
            $table->string('field_of_study_en')->nullable();
            $table->string('field_of_study_id')->nullable();
            $table->string('start_year')->nullable();
            $table->string('end_year')->nullable();
            $table->string('thesis_title')->nullable();
            $table->text('description_en')->nullable();
            $table->text('description_id')->nullable();
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('certifications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('issuing_organization');
            $table->string('issue_date')->nullable();
            $table->string('expiration_date')->nullable();
            $table->string('credential_id')->nullable();
            $table->string('verification_url')->nullable();
            $table->string('certificate_file')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('display_order')->default(0);
            $table->timestamps();
        });

        Schema::create('qa_portfolios', function (Blueprint $table) {
            $table->id();
            $table->string('title_en');
            $table->string('title_id');
            $table->string('slug')->unique();
            $table->string('context_en')->nullable();
            $table->string('context_id')->nullable();
            $table->string('feature_under_test_en')->nullable();
            $table->string('feature_under_test_id')->nullable();
            $table->text('objective_en')->nullable();
            $table->text('objective_id')->nullable();
            $table->text('test_scenario_en')->nullable();
            $table->text('test_scenario_id')->nullable();
            $table->text('expected_result_en')->nullable();
            $table->text('expected_result_id')->nullable();
            $table->text('actual_result_en')->nullable();
            $table->text('actual_result_id')->nullable();
            $table->string('severity')->nullable();
            $table->string('resolution_status')->default('verified');
            $table->text('retesting_result_en')->nullable();
            $table->text('retesting_result_id')->nullable();
            $table->text('lessons_learned_en')->nullable();
            $table->text('lessons_learned_id')->nullable();
            $table->boolean('is_example')->default(false);
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('display_order')->default(0);
            $table->timestamps();
        });

        Schema::create('resumes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('file_path');
            $table->string('original_filename');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamp('uploaded_at')->nullable();
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject');
            $table->text('message');
            $table->string('status')->default('unread'); // unread, read, archived
            $table->string('ip_address')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('social_links', function (Blueprint $table) {
            $table->id();
            $table->string('platform');
            $table->string('label');
            $table->string('url');
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general');
            $table->timestamps();
        });

        Schema::create('seo_settings', function (Blueprint $table) {
            $table->id();
            $table->string('page_key')->unique();
            $table->string('meta_title_en')->nullable();
            $table->string('meta_title_id')->nullable();
            $table->string('meta_description_en')->nullable();
            $table->string('meta_description_id')->nullable();
            $table->string('og_image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_settings');
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('social_links');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('resumes');
        Schema::dropIfExists('qa_portfolios');
        Schema::dropIfExists('certifications');
        Schema::dropIfExists('educations');
        Schema::dropIfExists('project_images');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('project_categories');
        Schema::dropIfExists('skills');
        Schema::dropIfExists('skill_categories');
        Schema::dropIfExists('experience_responsibilities');
        Schema::dropIfExists('experiences');
        Schema::dropIfExists('hero_sections');
        Schema::dropIfExists('profiles');
    }
};
