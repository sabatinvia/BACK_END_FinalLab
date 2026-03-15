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
    Schema::create('students', function (Blueprint $table) {
        $table->id();
        $table->string('student_id')->unique();      // 👈 i-add
        $table->string('first_name');
        $table->string('last_name');
        $table->string('email')->unique();
        $table->enum('gender', ['Male', 'Female']);
        $table->date('birthdate');
        $table->string('address');                   // 👈 i-add
        $table->string('contact_number');            // 👈 i-add
        $table->foreignId('course_id')->constrained('courses')->onDelete('cascade'); 
        $table->integer('year_level');               // 👈 i-add
        $table->enum('status', ['Active', 'Inactive', 'Graduated', 'Dropped']); // 👈 i-add
        $table->date('enrollment_date'); 
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};  