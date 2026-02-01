<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration to create the cuti (leave) table for leave management system.
 *
 * Creates: cuti table with user association, leave type, dates, and status tracking.
 * This migration supports the cuti (leave) application functionality.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the cuti table with all required fields for leave management.
     */
    public function up(): void
    {
        Schema::create('cuti', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('jenis_cuti_id')
                  ->constrained('jenis_cuti');

            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->integer('lama_hari');

            $table->text('alasan');
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])
                  ->default('pending');

            $table->text('catatan_pimpinan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * Removes the cuti table and its associated data.
     * Foreign key constraints are automatically handled by Schema::dropIfExists.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuti');
    }
};
