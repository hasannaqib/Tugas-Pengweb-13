<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    //

    protected $fillable = [
        'name',
        'price',
        'stock',
        'store_id',
    ];

    /**
     * Optional relation to Store. The products table may not have a store_id
     * column in the current database. This relation is safe to call — it will
     * return null if no foreign key exists or is not set.
     */
    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}