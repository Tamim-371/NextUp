<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ReplaceScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('barber')) ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'hours' => ['required', 'array'],
            'hours.*.day_of_week' => ['required', 'integer', 'between:0,6'],
            'hours.*.start_time' => ['required', 'date_format:H:i'],
            'hours.*.end_time' => ['required', 'date_format:H:i'],
            'breaks' => ['required', 'array'],
            'breaks.*.day_of_week' => ['required', 'integer', 'between:0,6'],
            'breaks.*.start_time' => ['required', 'date_format:H:i'],
            'breaks.*.end_time' => ['required', 'date_format:H:i'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            foreach (['hours', 'breaks'] as $group) {
                foreach ($this->input($group, []) as $index => $row) {
                    if (! isset($row['start_time'], $row['end_time'])) {
                        continue;
                    }

                    if ($row['end_time'] <= $row['start_time']) {
                        $validator->errors()->add(
                            "{$group}.{$index}.end_time",
                            'The end time must be after the start time.',
                        );
                    }
                }
            }
        });
    }
}
