<?php

namespace App\Listeners;

use App\Events\OrderCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class SendOrderNotificationToProvider implements ShouldQueue
{
    public function handle(OrderCreated $event): void
    {
        Log::info('ORDER EVENT TRIGGERED', [
            'order_id' => $event->order->id,
            'provider_id' => $event->order->provider_id ?? null,
        ]);
    }
}
