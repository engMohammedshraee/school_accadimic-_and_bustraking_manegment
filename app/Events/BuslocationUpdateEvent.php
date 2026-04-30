<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\BusLocation;
use Illuminate\Support\Facades\Log;

class BuslocationUpdateEvent implements ShouldBroadcast // ⬅️ يجب أن يكون event للبث
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $location;
    public $busId;

    /**
     * إنشاء مثيل الحدث.
     */
    public function __construct(BusLocation $location)
    {
        $this->location = $location;
        $this->busId = $location->bus_id;
    }

    /**
     * القنوات التي يجب البث إليها (القناة العامة لكل باص).
     */
    public function broadcastOn(): array
    {
        // الجميع يستمع لهذه القناة لرؤية الموقع على الخريطة
        return [
            new Channel('bus.location.' . $this->busId),
        ];
    }

    /**
     * البيانات التي سيتم بثها (Payload).
     */
    public function broadcastWith(): array
    {
        return [
            'bus_id' => $this->busId,
            'latitude' => $this->location->latitude,
            'longitude' => $this->location->longitude,
            'timestamp' => now()->toDateTimeString(),
        ];
    }
}
