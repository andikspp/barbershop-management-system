<?php

namespace App\Http\Requests\Concerns;

trait CalculatesBookingTotals
{
    /**
     * Hitung total dari detail layanan; nilai total kiriman browser diabaikan.
     *
     * @param array<int, array<string, mixed>> $items
     * @return array{total_duration_minutes:int, subtotal:float, discount_amount:float, total_amount:float}
     */
    protected function calculateBookingTotals(array $items, string $discountType, ?float $discountPercent, float $discountAmount): array
    {
        $rows = collect($items);
        $subtotal = round((float) $rows->sum(fn (array $item): float => (float) $item['price'] * (int) $item['qty']), 2);

        if ($discountType === 'percentage') {
            $discountAmount = round($subtotal * ($discountPercent ?? 0.0) / 100, 2);
        }

        return [
            'total_duration_minutes' => (int) $rows->sum(fn (array $item): int => (int) $item['duration_minutes'] * (int) $item['qty']),
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'total_amount' => round($subtotal - $discountAmount, 2),
        ];
    }
}
