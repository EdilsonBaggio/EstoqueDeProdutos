<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'store_id',
        'name',
        'price',
        'quantity',
        'image',
        'description',
        'detailed_description',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
