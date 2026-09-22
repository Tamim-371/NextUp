<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBarberRequest;
use App\Http\Requests\UpdateBarberRequest;
use App\Http\Resources\BarberResource;
use App\Models\Barber;
use App\Services\BarberProfileService;
use Illuminate\Validation\ValidationException;

class BarberController extends Controller
{
    public function index()
    {
        return BarberResource::collection(Barber::with('user')->paginate());
    }

    public function show(Barber $barber)
    {
        return new BarberResource($barber->load('user', 'services'));
    }

    public function store(StoreBarberRequest $request, BarberProfileService $barbers)
    {
        $this->authorize('create', Barber::class);

        if ($request->user()->barber) {
            throw ValidationException::withMessages([
                'barber' => ['A barber profile already exists.'],
            ]);
        }

        $barber = $barbers->createEmptyProfile($request->user());

        return (new BarberResource($barber))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateBarberRequest $request, Barber $barber)
    {
        $barber->update($request->validated());

        return new BarberResource($barber);
    }
}
