<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * Definisi omzet: booking yang sudah lunas dan tidak dibatalkan.
     * Dipakai semua perhitungan pendapatan supaya angkanya konsisten.
     */
    public const REVENUE_CONDITION = "bookings.payment_status = 'paid' AND bookings.status <> 'cancelled'";

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'barbershop_id',
        'booking_code',
        'customer_id',
        'customer_name',
        'staff_id',
        'booking_date',
        'booking_time',
        'total_duration_minutes',
        'subtotal',
        'discount_amount',
        'total_amount',
        'status',
        'payment_status',
        'payment_method',
        'cash_received',
        'change_amount',
        'paid_at',
        'notes',
        'checked_in_at',
        'completed_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'total_duration_minutes' => 'integer',
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'cash_received' => 'decimal:2',
            'change_amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'checked_in_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function scopeForBarbershop(Builder $query, int $barbershopId): Builder
    {
        return $query->where('barbershop_id', $barbershopId);
    }

    public function scopeRevenue(Builder $query): Builder
    {
        return $query->whereRaw('('.self::REVENUE_CONDITION.')');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }
}
