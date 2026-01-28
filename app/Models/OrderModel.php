<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderModel extends Model
{    // Menyatakan nama tabel jika berbeda dengan nama model
    protected $table = 'orders';
    protected $fillable = [
    'id',
    'player_id',
    'server_id',
    'email_pelanggan',
    'diamond_package_id',
    'total_harga',
    'status',
    'snap_token',
    ];

   public function diamondPackage()
    {
    return $this->belongsTo(DiamondPackage::class, 'diamond_package_id');
    }

   
    use HasFactory;
    
}
