<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class menu extends Model
{
    use HasFactory;

    protected $fillable = ['nmmenu','category_id','harga','descripsi','gambar'];

    public function category(): BelongsTo {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
