<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_order',
        'user_id',
        'nama_pelanggan',
        'meja',
        'total_harga',
        'bayar',
        'kembalian',
        'status',
        'catatan',
    ];

    protected $casts = [
        'total_harga' => 'decimal:2',
        'bayar'       => 'decimal:2',
        'kembalian'   => 'decimal:2',
    ];

    // Relasi ke kasir / user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke detail item
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Generate kode order otomatis: ORD-YYYYMMDD-XXX
    public static function generateKode(): string
    {
        $today  = Carbon::today()->format('Ymd');
        $prefix = 'ORD-' . $today . '-';
        $last   = self::where('kode_order', 'like', $prefix . '%')
                      ->orderBy('id', 'desc')
                      ->first();

        $urutan = $last
            ? (int) substr($last->kode_order, -3) + 1
            : 1;

        return $prefix . str_pad($urutan, 3, '0', STR_PAD_LEFT);
    }

    // Scope: order hari ini
    public function scopeHariIni($query)
    {
        return $query->whereDate('created_at', Carbon::today());
    }

    // Scope: order yang selesai
    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai');
    }
}
