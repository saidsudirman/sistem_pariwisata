<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PackageItinerary extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_id',
        'day',
        'activity',
        'description',
        'time',
    ];

    protected function casts(): array
    {
        return [
            'day' => 'integer',
        ];
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}