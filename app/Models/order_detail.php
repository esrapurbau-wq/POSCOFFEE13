<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class order_detail extends Model
{
    use HasFactory;
    protected $fillable = ['order_id', 'menu_id', 'harga', 'qty', 'sub_total'];

    public function order() {
        return $this->belongsTo(order::class);
    }

    public function menu() {
        return $this->belongsTo(menu::class);
    }
}
