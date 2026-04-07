<?php

namespace App\Services;

use App\Models\SystemSetting;

class CurrencyService
{
    /**
     * Format an amount using the school's currency settings.
     */
    public function format(float $amount, ?int $schoolId = null): string
    {
        $schoolId = $schoolId ?? auth()->user()?->school_id;

        $symbol = SystemSetting::where('school_id', $schoolId)
            ->where('group', 'currency')
            ->where('key', 'symbol')
            ->value('value') ?? '$';

        $position = SystemSetting::where('school_id', $schoolId)
            ->where('group', 'currency')
            ->where('key', 'position')
            ->value('value') ?? 'left';

        $formatted = number_format($amount, 2);

        return $position === 'right'
            ? "{$formatted}{$symbol}"
            : "{$symbol}{$formatted}";
    }
}
