<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Reservation extends Model
{
    use HasFactory;

    // Reservation status constants
    const STATUS_PENDING = 'pending';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'user_id',
        'guest_name',
        'guest_email',
        'guest_phone',
        'room_id',
        'check_in',
        'check_out',
        'guests',
        'adults',
        'children',
        'total_price',
        'status',
        'payment_method',
        'payment_id',
        'special_requests'
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'total_price' => 'float',
        'adults' => 'integer',
        'children' => 'integer',
        'guests' => 'integer',
    ];

    /**
     * Get the user that owns the reservation.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the room associated with the reservation.
     */
    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Calculate the duration of the reservation in nights.
     *
     * @return int
     */
    public function getDurationInNightsAttribute()
    {
        // Make sure we have valid dates before calculating
        if (!$this->check_in || !$this->check_out) {
            return 1; // Default to 1 night if dates are missing
        }
        
        // Ensure we're working with Carbon instances
        $checkIn = $this->check_in instanceof Carbon ? $this->check_in : Carbon::parse($this->check_in);
        $checkOut = $this->check_out instanceof Carbon ? $this->check_out : Carbon::parse($this->check_out);
        
        // Ensure at least 1 night
        return max(1, $checkIn->diffInDays($checkOut));
    }

    /**
     * Calculate the total price based on room price and duration.
     *
     * @return float
     */
    public function calculateTotalPrice()
    {
        $room = $this->room;
        
        if (!$room) {
            return 0;
        }
        
        // Call the method directly instead of using the attribute
        $nights = $this->getDurationInNightsAttribute();
        
        // Ensure room price is numeric
        $price = is_numeric($room->price) ? (float)$room->price : 0;
        
        return $price * $nights;
    }

    /**
     * Check if the reservation is active (not cancelled).
     *
     * @return bool
     */
    public function isActive()
    {
        return $this->status !== self::STATUS_CANCELLED;
    }

    /**
     * Check if the reservation is pending.
     *
     * @return bool
     */
    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Check if the reservation is confirmed.
     *
     * @return bool
     */
    public function isConfirmed()
    {
        return $this->status === self::STATUS_CONFIRMED;
    }

    /**
     * Check if the reservation is cancelled.
     *
     * @return bool
     */
    public function isCancelled()
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * Check if the reservation is completed.
     *
     * @return bool
     */
    public function isCompleted()
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Confirm the reservation.
     *
     * @param string|null $paymentMethod
     * @param string|null $paymentId
     * @return bool
     */
    public function confirm($paymentMethod = null, $paymentId = null)
    {
        if ($paymentMethod) {
            $this->payment_method = $paymentMethod;
        }
        
        if ($paymentId) {
            $this->payment_id = $paymentId;
        }
        
        // Make sure total_price is set and is numeric
        if (empty($this->total_price) || !is_numeric($this->total_price)) {
            $this->total_price = (float)$this->calculateTotalPrice();
        }
        
        $this->status = self::STATUS_CONFIRMED;
        return $this->save();
    }

    /**
     * Cancel the reservation.
     *
     * @param string|null $reason
     * @return bool
     */
    public function cancel($reason = null)
    {
        $this->status = self::STATUS_CANCELLED;
        $this->special_requests = $reason ? $this->special_requests . "\n[Cancellation reason: {$reason}]" : $this->special_requests;
        return $this->save();
    }

    /**
     * Mark the reservation as completed.
     *
     * @return bool
     */
    public function complete()
    {
        $this->status = self::STATUS_COMPLETED;
        return $this->save();
    }

    /**
     * Check if the reservation dates overlap with another reservation for the same room.
     *
     * @return bool
     */
    public function hasOverlap()
    {
        return self::where('room_id', $this->room_id)
            ->where('id', '!=', $this->id)
            ->where('status', self::STATUS_CONFIRMED)
            ->where(function ($query) {
                $query->whereBetween('check_in', [$this->check_in, $this->check_out])
                    ->orWhereBetween('check_out', [$this->check_in, $this->check_out])
                    ->orWhere(function ($q) {
                        $q->where('check_in', '<=', $this->check_in)
                            ->where('check_out', '>=', $this->check_out);
                    });
            })
            ->exists();
    }

    /**
     * Scope a query to only include active reservations.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', [self::STATUS_PENDING, self::STATUS_CONFIRMED]);
    }

    /**
     * Scope a query to only include confirmed reservations.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeConfirmed($query)
    {
        return $query->where('status', self::STATUS_CONFIRMED);
    }

    /**
     * Scope a query to only include pending reservations.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope a query to only include cancelled reservations.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    /**
     * Scope a query to only include completed reservations.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /**
     * Scope a query to only include reservations for a specific date range.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string|Carbon $startDate
     * @param string|Carbon $endDate
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->where(function ($query) use ($startDate, $endDate) {
            $query->whereBetween('check_in', [$startDate, $endDate])
                ->orWhereBetween('check_out', [$startDate, $endDate])
                ->orWhere(function ($q) use ($startDate, $endDate) {
                    $q->where('check_in', '<=', $startDate)
                        ->where('check_out', '>=', $endDate);
                });
        });
    }

    /**
     * Scope a query to only include upcoming reservations.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUpcoming($query)
    {
        return $query->where('check_in', '>=', Carbon::today())
            ->whereIn('status', [self::STATUS_PENDING, self::STATUS_CONFIRMED])
            ->orderBy('check_in');
    }

    /**
     * Scope a query to only include current reservations.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCurrent($query)
    {
        $today = Carbon::today();
        return $query->where('check_in', '<=', $today)
            ->where('check_out', '>=', $today)
            ->where('status', self::STATUS_CONFIRMED);
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-calculate total price if not provided
        static::creating(function ($reservation) {
            if (empty($reservation->total_price)) {
                $reservation->total_price = (float)$reservation->calculateTotalPrice();
            }
        });
        
        // Ensure total_price is always numeric before saving
        static::saving(function ($reservation) {
            if (!is_numeric($reservation->total_price)) {
                $reservation->total_price = (float)$reservation->calculateTotalPrice();
            }
        });
    }
}