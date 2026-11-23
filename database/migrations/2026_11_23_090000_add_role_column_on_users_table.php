<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Default 'mitra' agar user lama (yang dibuat sebelum kolom ini ada) tidak kosong.
            $table->string('role')->default('mitra')->after('password');
        });

        // Jangan sampai semua user lama terkunci dari menu User:
        // jika belum ada Super Admin, jadikan user pertama (id terkecil) sebagai Super Admin.
        if (! DB::table('users')->where('role', 'Super Admin')->exists()) {
            $firstId = DB::table('users')->min('id');

            if ($firstId) {
                DB::table('users')->where('id', $firstId)->update(['role' => 'Super Admin']);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
