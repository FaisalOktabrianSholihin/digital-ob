<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Master form checklist (A, B, C, D ... sesuai FORM_OB.xlsx)
        Schema::create('form_templates', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('form_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_template_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->string('nama');
            $table->timestamps();
        });

        // Wilayah / ruangan. 'token' = isi QR (acak, tidak bisa ditebak)
        Schema::create('areas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('token', 40)->unique();
            $table->foreignId('form_template_id')->constrained()->restrictOnDelete();
            $table->string('frekuensi', 10)->default('harian'); // harian | mingguan
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // Satu laporan = satu ruangan + satu periode + satu shift
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('tanggal', 10);               // Y-m-d saat pertama diisi
            $table->string('periode', 10);               // harian: Y-m-d | mingguan: 2026-W48
            $table->string('shift', 10);                 // pagi | siang | mingguan
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['area_id', 'periode', 'shift']);
            $table->index('tanggal');
        });

        // Jawaban per item. Nama item disalin (snapshot) agar riwayat tetap utuh walau form diubah.
        Schema::create('submission_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('form_item_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->string('nama');
            $table->string('status', 5);                 // ok | tidak
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submission_items');
        Schema::dropIfExists('submissions');
        Schema::dropIfExists('areas');
        Schema::dropIfExists('form_items');
        Schema::dropIfExists('form_templates');
    }
};
