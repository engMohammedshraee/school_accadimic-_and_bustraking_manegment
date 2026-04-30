<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder; // تأكد من استيراد Builder
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Bus extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id',
        'driver_id',
        'plate_number',
        'capacity',
        'bus_number',
        'busAdmin_id',
        'status',
        'created_at',
        'updated_at'
    ];

    // العلاقات
    public function school()
    {
        return $this->belongsTo(School::class);
    }
     public function busadmin()
    {
        
        return $this->belongsTo(Teacher::class, 'busAdmin_id');
    }
    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function locations()
    {
        return $this->hasOne(BusLocation::class);
    }

    public function latestLocation()
    {
        return $this->hasOne(BusLocation::class)->latestOfMany();
    }

    // التحقق من أن رقم اللوحة فريد
    public function setPlateNumberAttribute($value)
    {
        $this->attributes['plate_number'] = strtoupper(str_replace(' ', '', $value));
    }

    // نطاق البحث
    public function scopeSearch(Builder $query, ?string $search = null): Builder
    {
        if (!$search) {
            return $query;
        }

        return $query->where(function($q) use ($search) {
            $q->where('plate_number', 'LIKE', "%{$search}%")
              ->orWhereHas('driver', function($q) use ($search) {
                  $q->where('name', 'LIKE', "%{$search}%");
              })
              ->orWhereHas('busadmin.user', function($q) use ($search) {
                  $q->where('name', 'LIKE', "%{$search}%");
              });
        });
    }

    // نطاق البحث برقم اللوحة
    public function scopeByPlateNumber($query, $plateNumber)
    {
        return $query->where('plate_number', 'like', "%{$plateNumber}%");
    }

    // نطاق بالمدرسة
    public function scopeBySchool($query, $schoolId)
    {
        return $query->where('school_id', $schoolId);
    }

    // نطاق بالسائق
    public function scopeByDriver($query, $driverId)
    {
        return $query->where('driver_id', $driverId);
    }
}
