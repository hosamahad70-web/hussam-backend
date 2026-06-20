<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Models\Service;
use App\Http\Resources\ServiceResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ServiceController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ServiceResource::collection(Service::with(['category', 'district'])->paginate(10));
    }

    public function show(Service $service): ServiceResource
    {
        return new ServiceResource($service->load(['category', 'district']));
    }

    public function store(StoreServiceRequest $request): JsonResponse
    {
        $service = Service::create($request->validated());
        return response()->json(['message' => 'تم إنشاء الخدمة بنجاح', 'data' => new ServiceResource($service)], 201);
    }

    public function update(StoreServiceRequest $request, Service $service): JsonResponse
    {
        $service->update($request->validated());
        return response()->json(['message' => 'تم تحديث الخدمة بنجاح', 'data' => new ServiceResource($service->fresh())]);
    }

    public function destroy(Service $service): JsonResponse
    {
        $service->delete();
        return response()->json(['message' => 'تم حذف الخدمة بنجاح'], 200);
    }
}
