<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Barang extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama',
        'stok',
        'stok_minimum',
        'satuan',
    ];

    // Scope: barang yang stoknya menipis (di bawah atau sama dengan stok_minimum)
    public function scopeMenipis($query)
    {
        return $query->whereColumn('stok', '<=', 'stok_minimum');
    }

    // Accessor: status ketersediaan
    public function getStatusAttribute(): string
    {
        return $this->stok > 0 ? 'Tersedia' : 'Habis';
    }

    // Accessor: apakah stok menipis
    public function getIsMenipisAttribute(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }
}
