<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $guarded = [];
    protected $casts = ['start_date' => 'datetime', 'end_date' => 'datetime'];

    public function menuItems()
    {
        return $this->belongsToMany(MenuItem::class);
    }
}
