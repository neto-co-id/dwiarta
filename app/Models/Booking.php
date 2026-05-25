<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'booking_code', 'customer_name', 'address', 'wa_number',
        'booking_date', 'booking_time', 'package_id', 'custom_package_name',
        'total_price', 'payment_status', 'dp_amount', 'paid_amount',
        'note', 'status', 'confirmed_at', 'completed_at',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'booking_time' => 'datetime:H:i',
        'total_price' => 'decimal:2',
        'dp_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'confirmed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Booking $b) {
            if (empty($b->booking_code)) {
                $b->booking_code = 'BK-' . now()->format('Ymd') . '-' . str_pad((string) (static::max('id') + 1), 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class)->latest();
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class);
    }

    public function packageName(): string
    {
        return $this->package?->name ?? $this->custom_package_name ?? '—';
    }

    public function balanceDue(): float
    {
        return max(0, (float) $this->total_price - (float) $this->paid_amount);
    }

    public function isFullyPaid(): bool
    {
        return $this->balanceDue() <= 0.0;
    }

    public function waLink(string $message = ''): string
    {
        $number = preg_replace('/\D+/', '', $this->wa_number);
        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        }

        return 'https://wa.me/' . $number . ($message !== '' ? '?text=' . rawurlencode($message) : '');
    }
}
