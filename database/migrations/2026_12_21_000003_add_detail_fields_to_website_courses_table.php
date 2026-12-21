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
        Schema::table('website_courses', function (Blueprint $table) {
            $table->string('start_date')->nullable()->after('duration');
            $table->text('enrollment_details')->nullable()->after('description');
            $table->string('calendar_image')->nullable()->after('image');
            $table->text('requirements')->nullable()->after('highlights');
            $table->string('tags')->nullable()->after('requirements');
            $table->text('audience')->nullable()->after('tags');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('website_courses', function (Blueprint $table) {
            $table->dropColumn([
                'start_date',
                'enrollment_details',
                'calendar_image',
                'requirements',
                'tags',
                'audience',
            ]);
        });
    }
};
