<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tugas khusus: pimpinan menitipkan pekerjaan tambahan untuk suatu wilayah/ruangan
        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dibuat_oleh')->constrained('users')->restrictOnDelete();
            $table->foreignId('ditugaskan_ke')->nullable()->constrained('users')->nullOnDelete(); // null = semua petugas
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('prioritas', 10)->default('normal'); // normal | penting | mendesak
            $table->string('tenggat', 10)->nullable();          // Y-m-d
            $table->string('status', 10)->default('baru');      // baru | selesai | batal
            $table->foreignId('diselesaikan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diselesaikan_at')->nullable();
            $table->text('catatan_selesai')->nullable();
            $table->timestamps();

            $table->index(['status', 'area_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};
