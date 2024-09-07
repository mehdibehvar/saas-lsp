<?php

namespace App\Core\BI\Events;

use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\Types\Timeline;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TimelineEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(private Timeline $timeline)
    {
    }

    public function broadcastOn()
    {
        return new PrivateChannel($this->timeline->getChannelName());
    }

    public function broadcastAs()
    {
        return $this->timeline->getEventName();
    }

    public function broadcastWith()
    {
        return $this->timeline->getOptions();
    }
}