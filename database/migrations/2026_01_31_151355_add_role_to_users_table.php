<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration to add role-related columns to users table.
 *
 * This migration adds:
 * - nip: Employee identification number (unique)
 * - jabatan: Job title/position
 * - role: User role (admin, pegawai, pimpinan)
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds user role columns with proper constraints and indexes.
     */
    public function up(): void
    {
        // Add columns only if they don't already exist
        Schema::table('users', function (Blueprint $table) {
            // NIP - Employee identification number
            if (!Schema::hasColumn('users', 'nip')) {
                $table->string('nip', 20)->nullable()->unique()->comment('Nomor Induk Pegawai')->after('id');
            }

            // Jabatan - Job title
            if (!Schema::hasColumn('users', 'jabatan')) {
                $table->string('jabatan', 100)->nullable()->comment('Jabatan/Pekerjaan')->after('nip');
            }

            // Role - User role with enum constraint and index for performance
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['admin', 'pegawai', 'pimpinan'])
                    ->default('pegawai')
                    ->comment('Role pengguna: admin, pegawai, pimpinan')
                    ->after('jabatan');
            }
        });

        // Add index on role column for query performance optimization
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'role') && !$table->hasIndex('users_role_index')) {
                $table->index('role', 'users_role_index');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * Safely removes the added columns in reverse order.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop index first (if exists) to avoid foreign key constraints issues
            $table->dropIndex('users_role_index');

            // Remove columns in reverse order of creation
            $table->dropColumn('role');
            $table->dropColumn('jabatan');
            $table->dropColumn('nip');
        });
    }
};
