<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Fighter extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'full_name',
        'slug',
        'nickname',
        'profile_image',
        'nationality',
        'date_of_birth',
        'height_cm',
        'weight_kg',
        'boxing_category',
        'stance',
        'wins',
        'losses',
        'draws',
        'biography',
        'status',
        'seo_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'height_cm' => 'integer',
            'weight_kg' => 'integer',
            'wins' => 'integer',
            'losses' => 'integer',
            'draws' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Fighter $fighter) {
            if (blank($fighter->slug)) {
                $fighter->slug = Str::slug($fighter->full_name);
            }
        });
    }

    public function fightsAsFighterOne(): HasMany
    {
        return $this->hasMany(Fighter::class, 'fighter_one_id');
    }

    public function fightsAsFighterTwo(): HasMany
    {
        return $this->hasMany(Fighter::class, 'fighter_two_id');
    }

    public function wonFights(): HasMany
    {
        return $this->hasMany(Fighter::class, 'winner_id');
    }
}
