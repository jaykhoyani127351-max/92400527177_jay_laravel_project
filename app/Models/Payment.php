<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'booking_id',
    'user_id',
    'yoga_class_id',
    'amount',
    'payment_method',
    'payment_status',
    'transaction_id',
    'payment_details',
    'paid_at',
])]
class Payment extends Model
{
    use HasFactory;

    /**
     * Supported checkout payment methods.
     *
     * @var array<string, string>
     */
    public const METHODS = [
        'upi' => 'UPI / QR Pay',
        'card' => 'Credit / Debit Card',
        'netbanking' => 'NetBanking',
        'studio_cash' => 'Pay at Studio',
    ];

    /**
     * Supported payment lifecycle statuses.
     *
     * @var array<string, string>
     */
    public const STATUSES = [
        'paid' => 'Paid',
        'pending' => 'Pending (Studio)',
        'refunded' => 'Refunded',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * Generate a unique studio payment reference code.
     */
    public static function generateTransactionId(): string
    {
        return 'YOG-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
    }

    /**
     * Get the booking associated with this payment.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the member who made this payment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the yoga class linked to this payment.
     */
    public function yogaClass(): BelongsTo
    {
        return $this->belongsTo(YogaClass::class);
    }

    /**
     * Return a formatted INR amount string.
     */
    public function formattedAmount(): string
    {
        if ((float) $this->amount <= 0.0) {
            return 'Free';
        }

        return '₹'.number_format((float) $this->amount, 2);
    }

    /**
     * Return a human-readable payment method label.
     */
    public function methodLabel(): string
    {
        if ($this->payment_method === 'free') {
            return 'Free Community Pass';
        }

        return self::METHODS[$this->payment_method] ?? ucfirst($this->payment_method);
    }

    /**
     * Return a human-readable payment status label.
     */
    public function statusLabel(): string
    {
        return self::STATUSES[$this->payment_status] ?? ucfirst($this->payment_status);
    }
}
