<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('category')->nullable()->after('duration');
            $table->string('instructor')->nullable()->after('category');
            $table->string('start_date')->nullable()->after('instructor');
            $table->decimal('original_price', 10, 2)->nullable()->after('start_date');
            $table->decimal('price', 10, 2)->nullable()->after('original_price');
            $table->string('image')->nullable()->after('price');
            $table->string('calendar_image')->nullable()->after('image');
            $table->text('description')->nullable()->after('calendar_image');
            $table->text('enrollment_details')->nullable()->after('description');
            $table->text('highlights')->nullable()->after('enrollment_details');
            $table->text('requirements')->nullable()->after('highlights');
            $table->string('tags')->nullable()->after('requirements');
            $table->text('audience')->nullable()->after('tags');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn([
                'category',
                'instructor',
                'start_date',
                'original_price',
                'price',
                'image',
                'calendar_image',
                'description',
                'enrollment_details',
                'highlights',
                'requirements',
                'tags',
                'audience',
            ]);
        });
    }
};
