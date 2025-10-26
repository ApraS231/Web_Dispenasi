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
        Schema::create('dispensations', function (Blueprint $table) {
            $table->id();
            
            // Data Siswa yang diinput dari form publik
            $table->string('student_name');
            $table->string('student_class');

            // Penanggung Jawab (Relasi ke tabel users)
            $table->foreignId('guardian_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('picket_teacher_id')->constrained('users')->onDelete('cascade');
            
            // Detail Dispensasi
            $table->date('dispensation_date');
            $table->time('dispensation_time');
            $table->text('reason');

            // Status Persetujuan
            $table->enum('guardian_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('picket_teacher_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('final_status', ['pending', 'approved', 'rejected'])->default('pending');
            
            // Informasi Tambahan
            $table->text('rejection_reason')->nullable();
            $table->string('pdf_path')->nullable();
            $table->string('token', 64)->unique()->nullable()->after('pdf_path');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dispensations');
    }
};
