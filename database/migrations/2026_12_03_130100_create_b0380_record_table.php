<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0380_record', function (Blueprint $table) {
            $table->id();
            $table->string('student_code');
            $table->string('course_name');
            $table->date('session_on')->nullable();
            $table->text('class_note')->nullable();
            $table->string('handler_name');
            $table->decimal('balance_due', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0380_record');
    }
};
