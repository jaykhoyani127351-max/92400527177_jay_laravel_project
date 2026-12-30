<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['yoga_class_id', 'user_id', 'status'])]
class Booking extends Model
{
    use HasFactory;

    /**
     * Get the yoga class associated with this booking.
     */
    public function yogaClass(): BelongsTo
    {
        return $this->belongsTo(YogaClass::class);
    }

    /**
     * Get the member who booked the yoga class.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the payment record for this booking.
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
