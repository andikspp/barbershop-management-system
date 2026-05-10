<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookingRequest extends FormRequest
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
        $barbershopId = $this->user()->barbershop_id ?? 1;

        return [
            'customer_id' => [
                'nullable',
                'integer',
                Rule::exists('customers', 'id')->where(fn ($query) => $query->where('barbershop_id', $barbershopId)),
            ],
            'customer_name' => ['required', 'string', 'max:255'],
            'staff_id' => [
                'nullable',
                'integer',
                Rule::exists('staffs', 'id')->where(fn ($query) => $query->where('barbershop_id', $barbershopId)),
            ],
            'booking_date' => ['required', 'date'],
            'booking_time' => ['required', 'date_format:H:i'],
            'total_duration_minutes' => ['required', 'integer', 'min:0'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'discount_type' => ['required', Rule::in(['nominal', 'percentage'])],
            'discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'discount_amount' => ['required', 'numeric', 'min:0', 'lte:subtotal'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['pending', 'in_progress', 'completed', 'cancelled'])],
            'notes' => ['nullable', 'string'],
            'checked_in_at' => ['nullable', 'date'],
            'completed_at' => ['nullable', 'date', 'after_or_equal:checked_in_at'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.service_id' => [
                'required',
                'integer',
                Rule::exists('services', 'id')->where(fn ($query) => $query->where('barbershop_id', $barbershopId)),
            ],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.duration_minutes' => ['required', 'integer', 'min:1'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $items = collect($this->input('items', []))
            ->filter(fn ($item) => is_array($item))
            ->map(function (array $item): array {
                return [
                    'service_id' => isset($item['service_id']) && $item['service_id'] !== '' ? (int) $item['service_id'] : null,
                    'qty' => isset($item['qty']) && $item['qty'] !== '' ? (int) $item['qty'] : null,
                    'duration_minutes' => isset($item['duration_minutes']) && $item['duration_minutes'] !== '' ? (int) $item['duration_minutes'] : null,
                    'price' => isset($item['price']) && $item['price'] !== '' ? (float) $item['price'] : null,
                ];
            })
            ->values()
            ->all();

        $subtotal = $this->filled('subtotal') ? (float) $this->input('subtotal') : 0.0;
        $discountType = (string) $this->input('discount_type', 'nominal');
        $discountPercent = $this->filled('discount_percent')
            ? max(0, min((float) $this->input('discount_percent'), 100))
            : null;
        $discountAmount = $this->filled('discount_amount') ? (float) $this->input('discount_amount') : 0.0;

        if ($discountType === 'percentage') {
            $effectivePercent = $discountPercent ?? 0.0;
            $discountAmount = round(($subtotal * $effectivePercent) / 100, 2);
        }

        $this->merge([
            'customer_id' => $this->filled('customer_id') ? (int) $this->input('customer_id') : null,
            'customer_name' => trim((string) $this->input('customer_name', '')),
            'staff_id' => $this->filled('staff_id') ? (int) $this->input('staff_id') : null,
            'discount_type' => $discountType,
            'discount_percent' => $discountPercent,
            'discount_amount' => $discountAmount,
            'notes' => $this->filled('notes')
                ? trim((string) $this->input('notes'))
                : null,
            'checked_in_at' => $this->filled('checked_in_at')
                ? str_replace('T', ' ', (string) $this->input('checked_in_at'))
                : null,
            'completed_at' => $this->filled('completed_at')
                ? str_replace('T', ' ', (string) $this->input('completed_at'))
                : null,
            'items' => $items,
        ]);
    }
}
