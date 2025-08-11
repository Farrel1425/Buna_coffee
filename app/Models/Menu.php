<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
     use HasFactory;

    protected $fillable = [
        'nama_menu',
        'deskripsi',
        'harga',
        'gambar',
    ];

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class);
    }

    public function favorit()
    {
        return $this->hasMany(Favorit::class, 'menu_id', 'id');
    }
}
