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
        Schema::table('posts', function (Blueprint $table) {
            $table->string('duration')->nullable(); // Текстовое поле, необязательное
            $table->string('language')->nullable(); // Текстовое поле, необязательное
            $table->string('age_restriction')->nullable(); // Текстовое поле с перечисленными значениями
            $table->string('quality')->nullable(); // Текстовое поле с перечисленными значениями
            $table->date('release_date')->nullable(); // Поле даты, необязательное
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('duration');
            $table->dropColumn('language');
            $table->dropColumn('age_restriction');
            $table->dropColumn('quality');
            $table->dropColumn('release_date');
        });
    }
};
