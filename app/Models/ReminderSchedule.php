<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReminderSchedule extends Model
{
    protected $fillable = [
        'name', 'interval_value', 'interval_unit',
        'default_message', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'interval_value' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class);
    }

    public function intervalLabel(): string
    {
        $unit = match ($this->interval_unit) {
            'days' => 'hari',
            'weeks' => 'minggu',
            'months' => 'bulan',
            default => $this->interval_unit,
        };

        return $this->interval_value . ' ' . $unit;
    }
}
