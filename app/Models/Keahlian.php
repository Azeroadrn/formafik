<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Keahlian extends Model
{
    protected $table = 'keahlian';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'nama_keahlian',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function ormawa(): BelongsToMany
    {
        return $this->belongsToMany(Ormawa::class, 'ormawa_keahlian', 'keahlian_id', 'ormawa_id')
            ->withTimestamps();
    }
}
