<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('website_course_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('participant_id')->nullable()->after('order_number')->index();
        });
    }

    public function down(): void
    {
        Schema::table('website_course_orders', function (Blueprint $table) {
            $table->dropColumn('participant_id');
        });
    }
};
