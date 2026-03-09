<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('teams')) {
            return;
        }

        Schema::table('teams', function (Blueprint $table) {
            if (!Schema::hasColumn('teams', 'ketua_id')) {
                $table->unsignedBigInteger('ketua_id')->nullable()->after('nama');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('teams')) {
            return;
        }

        Schema::table('teams', function (Blueprint $table) {
            if (Schema::hasColumn('teams', 'ketua_id')) {
                $table->dropColumn('ketua_id');
            }
        });
    }
};
