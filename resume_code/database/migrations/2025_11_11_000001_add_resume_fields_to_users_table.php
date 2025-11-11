<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'phone')) $table->string('phone')->nullable();
            if (!Schema::hasColumn('users', 'address')) $table->string('address')->nullable();
            if (!Schema::hasColumn('users', 'birthday')) $table->date('birthday')->nullable();
            if (!Schema::hasColumn('users', 'age')) $table->integer('age')->nullable();
            if (!Schema::hasColumn('users', 'skills')) $table->text('skills')->nullable();
            if (!Schema::hasColumn('users', 'education_text')) $table->text('education_text')->nullable();
            if (!Schema::hasColumn('users', 'hobbies')) $table->text('hobbies')->nullable();
            if (!Schema::hasColumn('users', 'photo')) $table->string('photo')->nullable();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone','address','birthday','age','skills','education_text','hobbies','photo']);
        });
    }
};
