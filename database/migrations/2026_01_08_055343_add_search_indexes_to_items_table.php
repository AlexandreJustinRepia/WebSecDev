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
        Schema::table('items', function (Blueprint $table) {
            // Searchable index columns (NOT encrypted)
            $table->string('name_index')->nullable()->after('name');
            $table->text('description_index')->nullable()->after('description');

            // Optional: DB index for faster search
            $table->index('name_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropIndex(['name_index']);
            $table->dropColumn(['name_index', 'description_index']);
        });
    }
};
