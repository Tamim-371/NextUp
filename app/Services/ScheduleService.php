<?php

namespace App\Services;

use App\Models\Barber;
use App\Models\BlockedTime;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ScheduleService
{
    /**
     * Replace the barber's recurring weekly hours and breaks in one transaction.
     *
     * @param  array<int, array{day_of_week: int, start_time: string, end_time: string}>  $hours
     * @param  array<int, array{day_of_week: int, start_time: string, end_time: string}>  $breaks
     */
    public function replaceWeekly(Barber $barber, array $hours, array $breaks): void
    {
        DB::transaction(function () use ($barber, $hours, $breaks) {
            $barber->workingHours()->delete();
            $barber->scheduleBreaks()->delete();
            $barber->workingHours()->createMany($hours);
            $this->assertBreaksFitHours($hours, $breaks);
            $barber->scheduleBreaks()->createMany($breaks);
        });
    }

    /**
     * @param  array<int, array{day_of_week: int, start_time: string, end_time: string}>  $hours
     * @param  array<int, array{day_of_week: int, start_time: string, end_time: string}>  $breaks
     */
    public function assertBreaksFitHours(array $hours, array $breaks): void
    {
        foreach ($breaks as $break) {
            $fits = false;

            foreach ($hours as $hour) {
                if ((int) $hour['day_of_week'] !== (int) $break['day_of_week']) {
                    continue;
                }

                $hourStart = Carbon::parse($hour['start_time']);
                $hourEnd = Carbon::parse($hour['end_time']);
                $breakStart = Carbon::parse($break['start_time']);
                $breakEnd = Carbon::parse($break['end_time']);

                if ($breakStart->gte($hourStart) && $breakEnd->lte($hourEnd) && $breakStart->lt($breakEnd)) {
                    $fits = true;
                    break;
                }
            }

            if (! $fits) {
                throw ValidationException::withMessages([
                    'breaks' => ['Each break must sit fully inside working hours for that weekday.'],
                ]);
            }
        }
    }

    /**
     * @param  array{start_time: string, end_time: string, reason?: string|null}  $data
     */
    public function addBlock(Barber $barber, array $data): BlockedTime
    {
        return $barber->blockedTimes()->create($data);
    }

    public function deleteBlock(Barber $barber, BlockedTime $block): void
    {
        if ($block->barber_id !== $barber->id) {
            abort(404);
        }

        $block->delete();
    }
}
