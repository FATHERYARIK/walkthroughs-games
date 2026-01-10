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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string(column: 'title');
            $table->text(column: 'content');
            $table->unsignedBigInteger(column: 'category_id')->nullable();
            $table->timestamps();
            $table->index(columns: 'category_id', name: 'post_category_idx');
            $table->foreign(columns: 'category_id', name: 'post_category_fk')->on(table: 'categories')->references(columns: 'id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
