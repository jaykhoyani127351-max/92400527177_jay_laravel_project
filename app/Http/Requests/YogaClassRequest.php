<?php

namespace App\Http\Requests;

use App\Models\YogaClass;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

class YogaClassRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'class_name' => ['required', 'string', 'max:120'],
            'yoga_style' => ['required', 'string', 'max:80'],
            'instructor' => ['required', 'string', 'max:120'],
            'class_date' => ['required', 'date_format:Y-m-d'],
            'class_time' => ['required', 'date_format:H:i'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:240'],
            'capacity' => ['required', 'integer', 'min:1', 'max:200'],
            'fee' => ['required', 'numeric', 'min:0', 'max:99999.99'],
            'venue' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom validation messages for yoga class attributes.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'class_date.date_format' => 'Please enter a valid class date (YYYY-MM-DD).',
            'class_time.date_format' => 'Please enter a valid class start time (HH:MM).',
            'duration_minutes.min' => 'Class duration must be at least 15 minutes.',
            'duration_minutes.max' => 'Class duration cannot exceed 240 minutes (4 hours).',
            'capacity.min' => 'Class capacity must be at least 1 participant.',
            'capacity.max' => 'Class capacity cannot exceed 200 participants.',
            'fee.min' => 'Class fee cannot be negative.',
        ];
    }

    /**
     * Configure the validator instance with schedule date/time checks.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->hasAny(['class_date', 'class_time'])) {
                return;
            }

            $date = (string) $this->input('class_date');
            $time = (string) $this->input('class_time');
            $scheduledAt = Carbon::createFromFormat('Y-m-d H:i', $date.' '.$time);

            if ($scheduledAt === false) {
                $validator->errors()->add('class_date', 'The class date and time combination is invalid.');

                return;
            }

            /** @var YogaClass|null $existing */
            $existing = $this->route('yoga_class');

            if ($existing !== null) {
                $confirmedCount = $existing->confirmedBookings()->count();

                if ((int) $this->input('capacity') < $confirmedCount) {
                    $validator->errors()->add(
                        'capacity',
                        "Capacity cannot be less than the {$confirmedCount} already confirmed bookings."
                    );
                }
            }

            $scheduleChanged = $existing === null
                || $existing->scheduled_at->format('Y-m-d H:i') !== $scheduledAt->format('Y-m-d H:i');

            if (! $scheduleChanged) {
                return;
            }

            if ($scheduledAt->copy()->startOfDay()->lt(today())) {
                $validator->errors()->add('class_date', 'The class date cannot be in the past.');

                return;
            }

            if ($scheduledAt->lt(now()->startOfMinute())) {
                $validator->errors()->add('class_time', 'The class time must be in the future.');
            }
        });
    }

    /**
     * Return sanitized model attributes ready for persistence.
     *
     * @return array<string, mixed>
     */
    public function classAttributes(): array
    {
        $validated = $this->validated();

        $scheduledAt = Carbon::createFromFormat(
            'Y-m-d H:i',
            $validated['class_date'].' '.$validated['class_time']
        );

        return [
            'class_name' => trim($validated['class_name']),
            'yoga_style' => trim($validated['yoga_style']),
            'instructor' => trim($validated['instructor']),
            'scheduled_at' => $scheduledAt,
            'duration_minutes' => (int) $validated['duration_minutes'],
            'capacity' => (int) $validated['capacity'],
            'fee' => round((float) $validated['fee'], 2),
            'venue' => trim($validated['venue']),
            'description' => isset($validated['description']) && trim($validated['description']) !== ''
                ? trim($validated['description'])
                : null,
        ];
    }
}
