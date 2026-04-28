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
        Schema::table('abouts', function (Blueprint $table) {
            $table->string('thumbnail')->nullable()->after('about_content');
            $table->longText('our_mission')->nullable()->after('thumbnail');
            $table->longText('our_vision')->nullable()->after('our_mission');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('abouts', function (Blueprint $table) {
            $table->dropColumn('thumbnail');
            $table->dropColumn('our_mission');
            $table->dropColumn('our_vision');
        });
    }
};
