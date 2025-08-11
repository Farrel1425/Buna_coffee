<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Menu;

class Keranjang extends Model
{
    protected $table = 'keranjangs';
    protected $fillable = ['id_user', 'id_menu', 'jumlah', 'catatan', 'total_harga'];

    public function user() {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function menu() {
        return $this->belongsTo(Menu::class, 'id_menu');
    }
}
