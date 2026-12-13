<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('artists', function (Blueprint $table) {
            $table->string('country', 60)->default('US-UK')->after('bio')->index();
        });

        Schema::table('songs', function (Blueprint $table) {
            $table->string('country', 60)->default('US-UK')->after('category_id')->index();
        });
    }

    public function down(): void
    {
        Schema::table('artists', function (Blueprint $table) {
            $table->dropColumn('country');
        });

        Schema::table('songs', function (Blueprint $table) {
            $table->dropColumn('country');
        });
    }
};
