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
        Schema::table('teams', function (Blueprint $table) {
            $table->text('facebook')->nullable()->after('expertise');
            $table->text('linkedIn')->nullable()->after('facebook');
            $table->text('instagram')->nullable()->after('linkedIn');
            $table->text('twitter')->nullable()->after('instagram');
            $table->longText('description')->nullable()->after('twitter');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->dropColumn('facebook');
            $table->dropColumn('linkedIn');
            $table->dropColumn('instagram');
            $table->dropColumn('twitter');
            $table->dropColumn('description');
        });
    }
};
