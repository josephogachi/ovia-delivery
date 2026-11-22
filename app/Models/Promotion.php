<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $guarded = [];
    protected $casts = ['start_date' => 'datetime', 'end_date' => 'datetime'];

    public function menuItems()
    {
        return $this->belongsToMany(MenuItem::class);
    }

    /** Switched on, already started and not yet ended. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('start_date')->orWhere('start_date', '<=', now()))
            ->where(fn ($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', now()));
    }

    public function isVideo(): bool
    {
        return in_array(strtolower(pathinfo((string) $this->media_path, PATHINFO_EXTENSION)), ['mp4', 'webm', 'mov', 'm4v', 'ogg'], true);
    }

    public function endingSoon(): bool
    {
        return $this->end_date && $this->end_date->between(now(), now()->addDays(3));
    }
}