<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentSetting extends Model
{
    protected $fillable = [
        'school_id',
        'gateway',
        'key',
        'value',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public static function getForGateway(int $schoolId, string $gateway): array
    {
        return static::where('school_id', $schoolId)
            ->where('gateway', $gateway)
            ->pluck('value', 'key')
            ->toArray();
    }
}
