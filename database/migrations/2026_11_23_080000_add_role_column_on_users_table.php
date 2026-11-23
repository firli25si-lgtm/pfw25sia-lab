<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // default agar user lama (yang sudah ada di tabel) tidak error
            $table->string('role')->default('Mitra')->after('password');
        });

        // User pertama (akun yang sudah ada) dijadikan Super Admin
        // supaya tidak terkunci dari menu User setelah middleware aktif.
        $firstId = DB::table('users')->min('id');
        if ($firstId) {
            DB::table('users')->where('id', $firstId)->update(['role' => 'Super Admin']);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
