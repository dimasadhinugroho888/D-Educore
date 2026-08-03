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
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('subject_code')->unique();
            $table->string('subject_title');
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('units')->default(3);
            $table->foreignId('course_program_id')->nullable()->constrained()->nullOnDelete();
            $table->string('class_file_path')->nullable();
            $table->string('class_file_name')->nullable();
            $table->string('status')->default('active')->comment('active/inactive');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
