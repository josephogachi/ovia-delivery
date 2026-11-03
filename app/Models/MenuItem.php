<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = [
        'category_id', 
        'name', 
        'slug', 
        'description', 
        'price', 
        'image', 
        'is_available'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function promotions()
    {
        return $this->belongsToMany(Promotion::class);
    }
    public function getActivePriceAttribute()
{
    // Find the highest active discount applied to this item
    $activePromotion = $this->promotions()
        ->where('is_active', true)
        ->where(function ($query) {
            $query->whereNull('start_date')->orWhere('start_date', '<=', now());
        })
        ->where(function ($query) {
            $query->whereNull('end_date')->orWhere('end_date', '>=', now());
        })
        ->orderByDesc('discount_percentage')
        ->first();

    if ($activePromotion && $activePromotion->discount_percentage) {
        return $this->price - ($this->price * ($activePromotion->discount_percentage / 100));
    }

    return $this->price; // Return normal price if no active promotions
}
}