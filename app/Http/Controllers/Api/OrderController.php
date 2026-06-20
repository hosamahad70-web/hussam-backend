<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\OrderService;
use App\Models\Order;

class OrderController extends Controller
{
    public function __construct(
        private OrderService $service
    ) {}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id'  => 'required|uuid',
            'customer_id' => 'required|exists:users,id',
            'provider_id' => 'nullable|exists:users,id',
            'price'       => 'required|numeric|min:1',
            'notes'       => 'nullable|string',
        ]);

        $order = $this->service->create($validated);

        return response()->json($order, 201);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string'
        ]);

        $order = $this->service->changeStatus($order, $request->status);

        return response()->json($order);
    }

    public function assign(Request $request, Order $order)
    {
        $request->validate([
            'provider_id' => 'required|exists:users,id'
        ]);

        $order = $this->service->assignProvider(
            $order,
            $request->provider_id
        );

        return response()->json($order);
    }
}
