<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    protected $fillable = [
        'booking_id', 'invoice_number', 'type', 'amount', 'paid_amount',
        'due_date', 'status', 'pdf_path', 'issued_at', 'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'due_date' => 'date',
        'issued_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public const TYPE_LABEL = [
        'dp' => 'Invoice DP',
        'pelunasan' => 'Invoice Pelunasan',
        'lunas' => 'Invoice Lunas',
        'full' => 'Invoice Pembayaran Penuh',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function typeLabel(): string
    {
        return self::TYPE_LABEL[$this->type] ?? ucfirst($this->type);
    }
}
