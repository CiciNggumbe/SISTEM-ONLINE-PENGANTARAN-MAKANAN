<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seller extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_seller';

    protected $table = 'sellers';

    protected $fillable = [
        'nama_seller',
        'alamat_seller',
        'telp_seller',
        'email_seller',
        'password_seller',
        'foto_seller',

        // pembayaran
        'nama_bank',
        'no_rekening',
        'atas_nama',
        'qris_image',
    ];

    protected $hidden = [
        'password_seller',
    ];
}
