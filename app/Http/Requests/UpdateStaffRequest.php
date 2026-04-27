<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStaffRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'is_active' => ['required', 'boolean'],
            'schedules' => ['required', 'array', 'size:7'],
            'schedules.*.day_of_week' => ['required', 'integer', 'between:0,6'],
            'schedules.*.is_working' => ['required', 'boolean'],
            'schedules.*.start_time' => ['nullable', 'date_format:H:i'],
            'schedules.*.end_time' => ['nullable', 'date_format:H:i'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            foreach ((array) $this->input('schedules', []) as $index => $schedule) {
                $isWorking = filter_var($schedule['is_working'] ?? false, FILTER_VALIDATE_BOOL);
                $startTime = $schedule['start_time'] ?? null;
                $endTime = $schedule['end_time'] ?? null;

                if ($isWorking && (blank($startTime) || blank($endTime))) {
                    $validator->errors()->add("schedules.$index.start_time", 'Jam mulai dan jam selesai wajib diisi saat hari kerja aktif.');
                }

                if ($isWorking && filled($startTime) && filled($endTime) && $endTime <= $startTime) {
                    $validator->errors()->add("schedules.$index.end_time", 'Jam selesai harus lebih besar dari jam mulai.');
                }
            }
        });
    }

    protected function prepareForValidation(): void
    {
        $phone = $this->filled('phone')
            ? preg_replace('/\s+/', '', trim((string) $this->input('phone')))
            : null;

        $schedules = [];

        for ($day = 0; $day <= 6; $day++) {
            $schedule = (array) $this->input("schedules.$day", []);
            $schedules[$day] = [
                'day_of_week' => $day,
                'is_working' => filter_var($schedule['is_working'] ?? false, FILTER_VALIDATE_BOOL),
                'start_time' => filled($schedule['start_time'] ?? null) ? trim((string) $schedule['start_time']) : null,
                'end_time' => filled($schedule['end_time'] ?? null) ? trim((string) $schedule['end_time']) : null,
            ];
        }

        $this->merge([
            'name' => trim((string) $this->input('name')),
            'phone' => $phone,
            'is_active' => $this->boolean('is_active'),
            'schedules' => $schedules,
        ]);
    }
}
