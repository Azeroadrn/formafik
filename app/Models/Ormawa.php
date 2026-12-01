<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ormawa extends Model
{
    protected $table = 'ormawa';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'kategori',
        'nama_ormawa',
        'deskripsi',
        'visi_misi',
        'proker',
        'persyaratan',
        'divisi_tersedia',
        'kuota',
        'tanggal_tutup',
        'is_aktif',
        'poster_ormawa',
        'file_template',
        'narahubung',
        'status_rekrutmen',
    ];

    protected function casts(): array
    {
        return [
            'kuota' => 'integer',
            'tanggal_tutup' => 'date',
            'is_aktif' => 'boolean',
        ];
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'ormawa_id');
    }

    public function keahlian(): BelongsToMany
    {
        return $this->belongsToMany(Keahlian::class, 'ormawa_keahlian', 'ormawa_id', 'keahlian_id')
            ->withTimestamps();
    }
}
