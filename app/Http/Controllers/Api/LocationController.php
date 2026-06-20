<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class LocationController extends Controller
{
    public function governorates(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'message' => 'Governorates endpoint works'
        ]);
    }

    public function districts(int $id): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'governorate_id' => $id
        ]);
    }
}
