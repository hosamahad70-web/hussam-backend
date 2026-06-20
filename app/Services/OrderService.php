<?php

namespace App\Services;

use App\Models\Order;

class OrderService
{
    public function create(array $data): Order
    {
        return Order::create([
            'service_id'  => $data['service_id'],
            'customer_id' => $data['customer_id'],
            'provider_id' => $data['provider_id'] ?? null,
            'price'       => $data['price'],
            'notes'       => $data['notes'] ?? null,
            'status'      => OrderStateMachine::PENDING,
        ]);
    }

    public function changeStatus(Order $order, string $status): Order
    {
        return OrderStateMachine::transition($order, $status);
    }

    public function assignProvider(Order $order, int $providerId): Order
    {
        $order->update([
            'provider_id' => $providerId
        ]);

        return OrderStateMachine::transition(
            $order,
            OrderStateMachine::ACCEPTED
        );
    }
}
