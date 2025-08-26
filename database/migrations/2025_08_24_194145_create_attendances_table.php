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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('class_id')->constrained();
            $table->foreignId('section_id')->constrained();
            $table->date('date');
            $table->enum('status', ['present', 'absent', 'late', 'leave']);
            $table->text('remarks')->nullable();
            $table->foreignId('marked_by')->constrained('users'); // Teacher who marked attendance
            $table->timestamps();
            
            // Prevent duplicate attendance records
            $table->unique(['student_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
