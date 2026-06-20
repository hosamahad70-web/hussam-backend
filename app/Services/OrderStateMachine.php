<?php

namespace App\Services;

use App\Models\Order;
use InvalidArgumentException;

class OrderStateMachine
{
    public const PENDING     = 'pending';
    public const ACCEPTED    = 'accepted';
    public const IN_PROGRESS = 'in_progress';
    public const COMPLETED   = 'completed';
    public const CANCELLED   = 'cancelled';

    private const ALLOWED = [
        self::PENDING => [self::ACCEPTED, self::CANCELLED],
        self::ACCEPTED => [self::IN_PROGRESS, self::CANCELLED],
        self::IN_PROGRESS => [self::COMPLETED, self::CANCELLED],
        self::COMPLETED => [],
        self::CANCELLED => [],
    ];

    public static function transition(Order $order, string $to): Order
    {
        $from = $order->status ?? self::PENDING;

        if (!isset(self::ALLOWED[$to])) {
            throw new InvalidArgumentException("Invalid state: $to");
        }

        if (!in_array($to, self::ALLOWED[$from])) {
            throw new InvalidArgumentException("Cannot move from $from to $to");
        }

        $order->update(['status' => $to]);

        return $order;
    }
}
