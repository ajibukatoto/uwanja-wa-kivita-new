<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fight extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'fight_title',
        'fighter_one_id',
        'fighter_two_id',
        'event_id',
        'fight_date',
        'venue',
        'weight_category',
        'number_of_rounds',
        'fight_type',
        'status',
        'winner_id',
        'result_method',
        'result_round',
        'result_description',
        'poster_image',
    ];

    protected function casts(): array
    {
        return [
            'fight_date' => 'datetime',
            'number_of_rounds' => 'integer',
            'result_round' => 'integer',
        ];
    }

    public function fighterOne(): BelongsTo
    {
        return $this->belongsTo(Fighter::class, 'fighter_one_id');
    }

    public function fighterTwo(): BelongsTo
    {
        return $this->belongsTo(Fighter::class, 'fighter_two_id');
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(Fighter::class, 'winner_id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
