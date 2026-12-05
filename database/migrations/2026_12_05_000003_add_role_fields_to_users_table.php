<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('no_hp', 20)->nullable()->after('email');
            $table->enum('role', ['warga', 'petugas', 'admin'])->default('warga')->after('password');
            $table->foreignId('dinas_id')->nullable()->after('role')->constrained('dinas')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('dinas_id');
            $table->dropColumn(['no_hp', 'role']);
        });
    }
};
