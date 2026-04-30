<?php

namespace App\Listeners;

use App\Events\BusLocationUpdated;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class UpdateParentDashboard implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(BusLocationUpdated $event): void
    {
        $bus = $event->bus;
        $location = $event->location;

        // تحديث cache لآخر موقع للحافلة
        $cacheKey = "bus_{$bus->id}_latest_location";
        Cache::put($cacheKey, [
            'latitude' => $location->latitude,
            'longitude' => $location->longitude,
            'updated_at' => $location->created_at
        ], now()->addMinutes(5));

        // إرسال update للـ WebSocket (إذا كان مستخدم)
        // broadcast(new BusLocationUpdated($bus, $location));
    }

    public function failed(BusLocationUpdated $event, \Throwable $exception): void
    {
        Log::error('Failed to update parent dashboard: ' . $exception->getMessage());
    }
}
