<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Claim extends Model
{
    protected $fillable = [
        'food_surplus_id', 'recipient_id',
        'claimed_portions', 'pickup_code', 'status'
    ];

    public function foodSurplus(): BelongsTo
    {
        return $this->belongsTo(FoodSurplus::class);
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(Recipient::class);
    }

    public function distribution(): HasOne
    {
        return $this->hasOne(Distribution::class);
    }
}