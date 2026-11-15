<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScheduleResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'hours' => WorkingHourResource::collection($this->whenLoaded('workingHours')),
            'breaks' => ScheduleBreakResource::collection($this->whenLoaded('scheduleBreaks')),
            'blocked_times' => BlockedTimeResource::collection($this->whenLoaded('blockedTimes')),
        ];
    }
}
