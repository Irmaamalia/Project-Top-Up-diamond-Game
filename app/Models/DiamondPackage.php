<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiamondPackage extends Model
{   
    protected $fillable = ['jumlah_diamond', 'harga'];

    public function orders()
    {
        return $this->hasMany(OrderModel::class);
    }
    use HasFactory;
   
}
