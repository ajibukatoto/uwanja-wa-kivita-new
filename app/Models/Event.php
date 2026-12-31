<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Event extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'featured_image',
        'location',
        'start_date',
        'end_date',
        'status',
        'seo_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Event $event) {
            if (blank($event->slug)) {
                $event->slug = Str::slug($event->title);
            }
        });
    }

    public function fights(): HasMany
    {
        return $this->hasMany(Fighter::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
