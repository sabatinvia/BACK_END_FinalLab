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
    Schema::create('course', function (Blueprint $table) {
        $table->id();
        $table->string('code')->unique();
        $table->string('name');
        $table->string('department');
        $table->text('description')->nullable();
        $table->integer('duration_years')->default(4);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('course');
}
};