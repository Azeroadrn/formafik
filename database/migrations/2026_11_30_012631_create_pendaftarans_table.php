
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('ormawa_id')
                ->constrained('ormawa')
                ->cascadeOnDelete();

            $table->string('divisi_pilihan', 100);
            $table->text('alasan_bergabung');
            $table->decimal('ipk', 3, 2)->default(3.50);
            $table->string('file_berkas');

            $table->enum('status_pendaftaran', [
                'Berkas Terkirim',
                'Perlu Revisi'
            ])->default('Berkas Terkirim');

            $table->timestamps();

            $table->unique(['user_id', 'ormawa_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};
