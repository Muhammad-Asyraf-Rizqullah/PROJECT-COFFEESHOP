<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama',
        'kategori',
        'harga',
        'stok',
        'gambar',
        'deskripsi',
        'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'harga'        => 'decimal:2',
    ];

    // Relasi: satu menu bisa ada di banyak order_items
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Scope: hanya menu yang tersedia
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)->where('stok', '>', 0);
    }

    // Accessor: label status stok
    public function getStatusStokAttribute(): string
    {
        return $this->stok > 0 ? 'Tersedia' : 'Habis';
    }

    // Accessor: URL gambar
    public function getGambarUrlAttribute(): string
    {
        return $this->gambar
            ? asset('storage/' . $this->gambar)
            : asset('images/no-image.png');
    }
}
