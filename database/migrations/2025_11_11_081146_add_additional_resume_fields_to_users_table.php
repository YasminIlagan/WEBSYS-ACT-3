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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'github')) {
                $table->string('github')->nullable();
            }
            if (!Schema::hasColumn('users', 'course')) {
                $table->string('course')->nullable();
            }
            if (!Schema::hasColumn('users', 'objective')) {
                $table->text('objective')->nullable();
            }
            if (!Schema::hasColumn('users', 'education')) {
                $table->text('education')->nullable();
            }
            if (!Schema::hasColumn('users', 'achievements')) {
                $table->text('achievements')->nullable();
            }
            if (!Schema::hasColumn('users', 'projects')) {
                $table->text('projects')->nullable();
            }
            if (!Schema::hasColumn('users', 'certifications')) {
                $table->text('certifications')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['github','course','objective','education','achievements','projects','certifications']);
        });
    }
};
