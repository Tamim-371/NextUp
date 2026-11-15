<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReplaceScheduleRequest;
use App\Http\Requests\StoreBlockedTimeRequest;
use App\Http\Resources\BlockedTimeResource;
use App\Http\Resources\ScheduleResource;
use App\Models\Barber;
use App\Models\BlockedTime;
use App\Services\ScheduleService;

class ScheduleController extends Controller
{
    public function show(Barber $barber): ScheduleResource
    {
        $barber->load(['workingHours', 'scheduleBreaks', 'blockedTimes']);

        return new ScheduleResource($barber);
    }

    public function replace(ReplaceScheduleRequest $request, Barber $barber, ScheduleService $schedule): ScheduleResource
    {
        $data = $request->validated();
        $schedule->replaceWeekly($barber, $data['hours'], $data['breaks']);
        $barber->load(['workingHours', 'scheduleBreaks', 'blockedTimes']);

        return new ScheduleResource($barber);
    }

    public function storeBlock(StoreBlockedTimeRequest $request, Barber $barber, ScheduleService $schedule)
    {
        $block = $schedule->addBlock($barber, $request->validated());

        return (new BlockedTimeResource($block))
            ->response()
            ->setStatusCode(201);
    }

    public function destroyBlock(Barber $barber, BlockedTime $block, ScheduleService $schedule)
    {
        $this->authorize('update', $barber);
        $schedule->deleteBlock($barber, $block);

        return response()->noContent();
    }
}
