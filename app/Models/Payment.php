<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';
    protected $primaryKey = 'id_payment';
    public $timestamps = true; 

    protected $fillable = [
    'id_order',
    'id_detailorder',
    'id_seller',
    'metode_pemb',
    'ongkos_kirim',
    'total_harga',
    'bukti_transfer',
];

    // Relasi ke DetailOrder
    public function detailOrder()
    {
        return $this->belongsTo(DetailOrder::class, 'id_detailorder', 'id_detailorder');
    }
}
