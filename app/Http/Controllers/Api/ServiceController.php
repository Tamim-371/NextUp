<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Models\Barber;

class ServiceController extends Controller  
{
    public function index(Barber $barber)
    {
        return ServiceResource::collection($barber->services);
    }

    public function store(StoreServiceRequest $request, Barber $barber)
    {
        $service = $barber->services()->create($request->validated());

        return (new ServiceResource($service))->response()->setStatusCode(201);
    }

    public function update(UpdateServiceRequest $request, Service $service)
    {
        $service->update($request->validated());

        return new ServiceResource($service);
    }

    public function destroy(Service $service)
    {
        $this->authorize('delete', $service);

        $service->delete();

        return response()->noContent();
    }
}
