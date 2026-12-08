<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pendaftaran extends Model
{
    public const STATUS_TERKIRIM = 'Berkas Terkirim';
    public const STATUS_REVISI = 'Perlu Revisi';
    public const STATUS_DITERIMA = 'Diterima';
    public const STATUS_DITOLAK = 'Ditolak';

    public const STATUSES = [
        self::STATUS_TERKIRIM,
        self::STATUS_REVISI,
        self::STATUS_DITERIMA,
        self::STATUS_DITOLAK,
    ];

    protected $table = 'pendaftaran';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'ormawa_id',
        'divisi_pilihan',
        'alasan_bergabung',
        'ipk',
        'file_berkas',
        'status_pendaftaran',
        'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'ipk' => 'float',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ormawa(): BelongsTo
    {
        return $this->belongsTo(Ormawa::class, 'ormawa_id');
    }
}
