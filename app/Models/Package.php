<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'duration_days',
        'duration_nights',
        'price',
        'quota',
        'meeting_point',
        'facilities',
        'requirements',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'facilities' => 'array',
            'requirements' => 'array',
        ];
    }

    public function destinations()
    {
        return $this->belongsToMany(Destination::class, 'package_destinations')
            ->withTimestamps();
    }

    public function itineraries()
    {
        return $this->hasMany(PackageItinerary::class);
    }

    public function bookings()
    {
        return $this->hasMany(PackageBooking::class);
    }
}