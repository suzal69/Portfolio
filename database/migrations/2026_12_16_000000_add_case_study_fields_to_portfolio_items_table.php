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
        Schema::table('portfolio_items', function (Blueprint $table) {
            $table->string('category')->default('qa'); // qa, full-stack, data
            $table->string('testing_types')->nullable(); // e.g. "Functional, Exploratory, RBAC, API"
            $table->text('testing_scope')->nullable();
            $table->text('outcome')->nullable();
            $table->json('coverage_matrix')->nullable(); // [{"area": "...", "status": "...", "notes": "..."}]
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('portfolio_items', function (Blueprint $table) {
            $table->dropColumn([
                'category',
                'testing_types',
                'testing_scope',
                'outcome',
                'coverage_matrix',
            ]);
        });
    }
};
