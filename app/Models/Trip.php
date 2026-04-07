<?php

namespace App\Models;

use App\Traits\HasSchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Trip extends Model
{
    use HasSchoolScope;

    protected $fillable = [
        'vehicle_id',
        'driver_id',
        'school_id',
        'started_at',
        'ended_at',
        'status',
        'starting_point',
        'last_location',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
