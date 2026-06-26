<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    protected $casts = [
        'date_product_add' => 'datetime',
        'expiration_date' => 'datetime',
    ];

    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn($value) => url('/storage/products/' . $value),
        );
    }

    public function location()
    {
        return $this->hasOne(Locations::class, 'product_id', 'id') ->orderByDesc('distributionDate');
    // return $this->hasOne(Locations::class, 'product_id', 'id')->latestOfMany('distributionDate');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function disposal()
    {
        return $this->belongsTo(Disposal::class);
    }

    public function repairs()
    {
        return $this->hasMany(Repair::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
