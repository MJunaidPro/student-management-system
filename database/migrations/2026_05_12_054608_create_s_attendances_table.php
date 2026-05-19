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
        Schema::create('s_attendances', function (Blueprint $table) {
    $table->id();

    $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
    $table->foreignId('course_id')->constrained()->onDelete('cascade');

    $table->date('date');
    $table->enum('status', ['Present', 'Absent']);

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('s_attendances');
    }
};
