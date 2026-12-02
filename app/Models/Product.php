<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'category', 'price', 'stock', 'image_url'];

    public function analytics(): HasMany
    {
        return $this->hasMany(Analytic::class);
    }
}