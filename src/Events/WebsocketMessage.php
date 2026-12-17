<?php namespace Matth\EventStack\System\Deploy\Service\Events;

use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class WebsocketMessage implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public string $timestamp;
    public string $hostname;

    public function broadcastOn(): array
    {
        return [new PrivateChannel('dashboard')];
    }
}
