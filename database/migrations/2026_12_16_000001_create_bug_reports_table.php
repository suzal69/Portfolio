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
        Schema::create('bug_reports', function (Blueprint $table) {
            $table->id();
            $table->string('bug_id')->unique(); // e.g. BUG-001
            $table->string('title');
            $table->string('severity')->default('medium'); // critical, high, medium, low
            $table->string('priority')->default('medium');
            $table->string('environment')->nullable();
            $table->text('preconditions')->nullable();
            $table->text('steps');
            $table->text('expected');
            $table->text('actual');
            $table->string('status')->default('open');
            $table->string('evidence_path')->nullable();
            $table->boolean('is_public')->default(true);
            $table->foreignId('portfolio_item_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bug_reports');
    }
};
