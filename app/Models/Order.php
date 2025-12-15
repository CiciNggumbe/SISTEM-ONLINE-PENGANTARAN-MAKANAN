<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id_order';

    protected $fillable = [
        'id_customer',
        'id_seller',
        'id_menu',
        'jumlah',
        'alamat',
        'total_harga',
        'biaya_pengiriman',
        'biaya_layanan',
        'total_keseluruhan',
        'tanggal_order',
        'status_order',
        'status_kitchen',
        'metode_pembayaran'
    ];

    public function menu() {
        return $this->belongsTo(Menu::class, 'id_menu', 'id_menu');
    }

    public function seller() {
        return $this->belongsTo(Seller::class, 'id_seller', 'id_seller');
    }

    public function customer() {
        return $this->belongsTo(Customer::class, 'id_customer', 'id_customer');
    }
    // Relasi ke detail orders
public function detailOrders()
{
    return $this->hasMany(DetailOrder::class, 'id_order');
}

// Relasi payments lewat detail orders
public function payments()
{
    return $this->hasManyThrough(
        Payment::class,
        DetailOrder::class,
        'id_order',       // FK di detail_orders
        'id_detailorder', // FK di payments
        'id_order',       // PK di orders
        'id_detailorder'  // PK di detail_orders
    );
}
}
