<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('mahasiswa')->index()->after('password');
            $table->string('nim')->nullable()->unique()->after('role');
            $table->string('prodi')->nullable()->after('nim');
            $table->string('phone')->nullable()->after('prodi');
            $table->foreignId('agency_id')->nullable()->after('phone')->constrained('agencies')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('agency_id');
            $table->dropUnique(['nim']);
            $table->dropIndex(['role']);
            $table->dropColumn(['role', 'nim', 'prodi', 'phone']);
        });
    }
};
