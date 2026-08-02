<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusLocation extends Model
{
    use HasFactory;

    protected $table = 'bus_locations';

    protected $fillable = [
        'bus_id',
        'latitude',
        'longitude'
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8'
    ];

    // العلاقات
    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }

    // نطاق للحصول على أحدث موقع
    public function scopeLatest($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    // نطاق للحصول على مواقع في فترة زمنية محددة
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    // نطاق بالحافلة
    public function scopeByBus($query, $busId)
    {
        return $query->where('bus_id', $busId);
    }

    // التحقق من وجود إحداثيات
    public function hasCoordinates()
    {
        return !is_null($this->latitude) && !is_null($this->longitude);
    }
}
