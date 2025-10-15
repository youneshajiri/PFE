<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'price',
        'image',
        'type',
        'capacity',
        'features',
        'status'
    ];

    protected $casts = [
        'features' => 'array',
        'capacity' => 'integer',
        'status'=> 'array',
        'services' => 'array',
        'price' => 'float',
    ];
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
    public function isAvailable($checkIn, $checkOut)
    {
        if ($this->status !== 'available') {
            return false;
        }

        return !$this->reservations()
            ->where('status', 'confirmed')
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->whereBetween('check_in', [$checkIn, $checkOut])
                    ->orWhereBetween('check_out', [$checkIn, $checkOut])
                    ->orWhere(function ($q) use ($checkIn, $checkOut) {
                        $q->where('check_in', '<=', $checkIn)
                            ->where('check_out', '>=', $checkOut);
                    });
            })
            ->exists();
    }
}