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
        Schema::table('category_video', function (Blueprint $table) {
            $table->id()->first();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('category_video', function (Blueprint $table) {
            $table->dropColumn(['id', 'created_at', 'updated_at', 'deleted_at']);
        });
    }
};
