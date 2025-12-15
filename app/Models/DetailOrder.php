<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailOrder extends Model
{
    use HasFactory;

    protected $table = 'detail_orders'; // disarankan pakai underscore, hindari spasi
    protected $primaryKey = 'id_detailorder';
    public $timestamps = false;

    protected $fillable = [
        'id_menu',
        'id_order',
        'total_orderan',
    ];

    // Relasi ke Menu
    public function order()
{
    return $this->belongsTo(Order::class, 'id_order');
}

public function menu()
{
    return $this->belongsTo(Menu::class, 'id_menu');
}

public function payments()
{
    return $this->hasMany(Payment::class, 'id_detailorder');
}


    // Relasi ke Diskon
    public function diskons()
    {
        return $this->hasMany(Diskon::class, 'id_detail_order', 'id_detailorder');
    }
    
}
