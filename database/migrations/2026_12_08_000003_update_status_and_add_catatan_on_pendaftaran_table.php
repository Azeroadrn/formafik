<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                "ALTER TABLE pendaftaran MODIFY status_pendaftaran ENUM('Berkas Terkirim', 'Perlu Revisi', 'Diterima', 'Ditolak') NOT NULL DEFAULT 'Berkas Terkirim'"
            );
        } else {
            Schema::table('pendaftaran', function (Blueprint $table) {
                $table->string('status_pendaftaran', 30)->default('Berkas Terkirim')->change();
            });
        }

        if (! Schema::hasColumn('pendaftaran', 'catatan_admin')) {
            Schema::table('pendaftaran', function (Blueprint $table) {
                $table->text('catatan_admin')->nullable()->after('status_pendaftaran');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pendaftaran', 'catatan_admin')) {
            Schema::table('pendaftaran', function (Blueprint $table) {
                $table->dropColumn('catatan_admin');
            });
        }

        if (DB::getDriverName() === 'mysql') {
            DB::table('pendaftaran')
                ->whereIn('status_pendaftaran', ['Diterima', 'Ditolak'])
                ->update(['status_pendaftaran' => 'Berkas Terkirim']);

            DB::statement(
                "ALTER TABLE pendaftaran MODIFY status_pendaftaran ENUM('Berkas Terkirim', 'Perlu Revisi') NOT NULL DEFAULT 'Berkas Terkirim'"
            );
        }
    }
};
