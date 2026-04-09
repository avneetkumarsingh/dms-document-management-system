<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('documentations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id');
            $table->foreignId('category_id')->nullable();
            $table->string('title');
            $table->string('slug');
            $table->longText('content');
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->foreignId('created_by');
            $table->foreignId('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('documentations');
    }
};
