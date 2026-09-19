<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BarberResource;
use App\Models\Barber;
use App\Http\Requests\UpdateBarberRequest;
use App\Http\Requests\StoreBarberRequest;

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

    public function update(UpdateBarberRequest $request, Barber $barber)
    {
        $barber->update($request->validated());

        return new BarberResource($barber);
    }

    public function store(StoreBarberRequest $request)
    {
    $this->authorize('create', Barber::class);

    // Relies on the unique(user_id) constraint — a second attempt throws
    // a QueryException that your exception handler should map to 422.
    $barber = app(BarberProfileService::class)->createEmptyProfile($request->user());

    return (new BarberResource($barber))->response()->setStatusCode(201);
    }
}
