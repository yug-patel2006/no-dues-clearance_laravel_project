<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('no_dues', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('enrollment_no')->index();
            $table->string('department');
            $table->unsignedTinyInteger('semester');
            $table->string('email')->nullable();
            $table->string('dues_type');
            $table->decimal('amount', 10, 2)->default(0);
            $table->string('status')->default('Pending');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('no_dues');
    }
};
