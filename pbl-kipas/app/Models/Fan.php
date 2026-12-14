<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fan extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'device_id',
        'status',
        'speed',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function setting(): HasOne
    {
        return $this->hasOne(FanSetting::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(FanHistory::class);
    }
}
