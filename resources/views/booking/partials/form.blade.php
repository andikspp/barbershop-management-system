@php
    $isEdit = isset($booking);
    $statusOptions = [
        'pending' => 'Menunggu',
        'in_progress' => 'Berlangsung',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];
    $itemRows = old('items');

    if (! is_array($itemRows)) {
        $itemRows = $isEdit
            ? $booking->items
                ->map(fn ($item) => [
                    'service_id' => $item->service_id,
                    'qty' => $item->qty,
                    'duration_minutes' => $item->duration_minutes,
                    'price' => $item->price,
                ])
                ->all()
            : [];
    }

    if ($itemRows === []) {
        $itemRows = [[
            'service_id' => '',
            'qty' => 1,
            'duration_minutes' => 0,
            'price' => 0,
        ]];
    }

    $selectedStaffId = (string) old('staff_id', $booking->staff_id ?? '');
    $currentStatus = old('status', $booking->status ?? 'pending');
    if ($currentStatus === 'confirmed') {
        $currentStatus = 'pending';
    }
    $selectedDiscountType = (string) old('discount_type', 'nominal');
    $discountPercentValue = old('discount_percent');
    if ($discountPercentValue === null || $discountPercentValue === '') {
        $discountPercentValue = 0;
    }
    $staffOptionRows = $staffs
        ->map(fn ($staffOption) => [
            'id' => (string) $staffOption->id,
            'name' => $staffOption->name,
        ])
        ->values()
        ->all();
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <x-input-label value="Kode Booking" />
        @if ($isEdit)
            <p class="mt-1 rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-sm font-medium text-gray-800">
                {{ $booking->booking_code }}
            </p>
            <p class="mt-2 text-xs text-gray-500">Kode booking dibuat otomatis oleh sistem.</p>
        @else
            <p class="mt-1 rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-600">
                Kode booking akan dibuat otomatis saat disimpan (format: BK-YYYYMMDD-0001).
            </p>
        @endif
    </div>

    <div>
        <x-input-label for="status" value="Status Booking" />
        <select
            id="status"
            name="status"
            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
            required
        >
            @foreach ($statusOptions as $value => $label)
                <option value="{{ $value }}" @selected($currentStatus === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="customer_name" value="Nama Pelanggan" />
        <x-text-input
            id="customer_name"
            name="customer_name"
            type="text"
            class="mt-1 block w-full"
            :value="old('customer_name', $booking->customer_name ?? $booking->customer?->name ?? '')"
            placeholder="Contoh: Budi"
            required
        />
        <p class="mt-2 text-xs text-gray-500">Wajib diisi untuk pencatatan transaksi cepat (walk-in/non-member).</p>
        <x-input-error :messages="$errors->get('customer_name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="customer_id" value="Pelanggan (Opsional)" />
        <select
            id="customer_id"
            name="customer_id"
            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
        >
            <option value="">- Pilih Pelanggan -</option>
            @foreach ($customers as $customerOption)
                <option value="{{ $customerOption->id }}" @selected((string) old('customer_id', $booking->customer_id ?? '') === (string) $customerOption->id)>
                    {{ $customerOption->name }} - {{ $customerOption->phone ?: '-' }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('customer_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="booking_date" value="Tanggal Booking" />
        <x-text-input
            id="booking_date"
            name="booking_date"
            type="date"
            class="mt-1 block w-full"
            :value="old('booking_date', isset($booking) ? $booking->booking_date?->format('Y-m-d') : '')"
            required
        />
        <x-input-error :messages="$errors->get('booking_date')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="booking_time" value="Jam Booking" />
        <x-text-input
            id="booking_time"
            name="booking_time"
            type="time"
            class="mt-1 block w-full"
            :value="old('booking_time', isset($booking) && $booking->booking_time ? substr((string) $booking->booking_time, 0, 5) : '')"
            required
        />
        <x-input-error :messages="$errors->get('booking_time')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="staff_id" value="Kapster (Opsional)" />
        <select
            id="staff_id"
            name="staff_id"
            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
        >
            <option value="">- Pilih Kapster -</option>
            @foreach ($staffs as $staffOption)
                <option value="{{ $staffOption->id }}" @selected($selectedStaffId === (string) $staffOption->id)>
                    {{ $staffOption->name }}
                </option>
            @endforeach
        </select>
        <p id="staff-availability-message" class="mt-2 text-xs text-gray-500">
            Pilih tanggal dan jam booking terlebih dahulu untuk membuka pilihan kapster.
        </p>
        <x-input-error :messages="$errors->get('staff_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="checked_in_at" value="Waktu Check-in (Opsional)" />
        <x-text-input
            id="checked_in_at"
            name="checked_in_at"
            type="datetime-local"
            class="mt-1 block w-full"
            :value="old('checked_in_at', isset($booking) && $booking->checked_in_at ? $booking->checked_in_at->format('Y-m-d\TH:i') : '')"
        />
        <x-input-error :messages="$errors->get('checked_in_at')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="completed_at" value="Waktu Selesai (Opsional)" />
        <x-text-input
            id="completed_at"
            name="completed_at"
            type="datetime-local"
            class="mt-1 block w-full"
            :value="old('completed_at', isset($booking) && $booking->completed_at ? $booking->completed_at->format('Y-m-d\TH:i') : '')"
        />
        <x-input-error :messages="$errors->get('completed_at')" class="mt-2" />
    </div>
</div>

<div class="mt-6">
    <div class="flex items-center justify-between gap-3">
        <x-input-label value="Detail Layanan" />
        <button
            type="button"
            id="add-booking-item"
            class="text-sm text-blue-600 hover:text-blue-800 font-medium"
        >
            + Tambah Layanan
        </button>
    </div>

    <div id="booking-items" class="mt-2 space-y-3" data-next-index="{{ count($itemRows) }}">
        @foreach ($itemRows as $index => $itemRow)
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 border border-gray-200 rounded-lg p-3 booking-item-row">
                <div class="md:col-span-5">
                    <x-input-label :for="'items_'.$index.'_service_id'" value="Layanan" />
                    <select
                        id="items_{{ $index }}_service_id"
                        name="items[{{ $index }}][service_id]"
                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm js-item-service"
                        required
                    >
                        <option value="">- Pilih Layanan -</option>
                        @foreach ($services as $serviceOption)
                            <option
                                value="{{ $serviceOption->id }}"
                                data-price="{{ (float) $serviceOption->price }}"
                                data-duration="{{ $serviceOption->duration_minutes }}"
                                @selected((string) ($itemRow['service_id'] ?? '') === (string) $serviceOption->id)
                            >
                                {{ $serviceOption->service_name }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('items.'.$index.'.service_id')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label :for="'items_'.$index.'_qty'" value="Jumlah" />
                    <x-text-input
                        :id="'items_'.$index.'_qty'"
                        :name="'items['.$index.'][qty]'"
                        type="number"
                        class="mt-1 block w-full js-item-qty"
                        :value="$itemRow['qty'] ?? 1"
                        min="1"
                        required
                    />
                    <x-input-error :messages="$errors->get('items.'.$index.'.qty')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label :for="'items_'.$index.'_duration_minutes'" value="Durasi (menit)" />
                    <x-text-input
                        :id="'items_'.$index.'_duration_minutes'"
                        :name="'items['.$index.'][duration_minutes]'"
                        type="number"
                        class="mt-1 block w-full js-item-duration"
                        :value="$itemRow['duration_minutes'] ?? 0"
                        min="1"
                        required
                    />
                    <x-input-error :messages="$errors->get('items.'.$index.'.duration_minutes')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label :for="'items_'.$index.'_price'" value="Harga" />
                    <x-text-input
                        :id="'items_'.$index.'_price'"
                        :name="'items['.$index.'][price]'"
                        type="number"
                        class="mt-1 block w-full js-item-price"
                        :value="$itemRow['price'] ?? 0"
                        min="0"
                        step="0.01"
                        required
                    />
                    <x-input-error :messages="$errors->get('items.'.$index.'.price')" class="mt-2" />
                </div>

                <div class="md:col-span-1 flex items-end">
                    <button
                        type="button"
                        class="text-red-600 hover:text-red-700 text-sm font-medium js-remove-item"
                    >
                        Hapus
                    </button>
                </div>
            </div>
        @endforeach
    </div>
    <x-input-error :messages="$errors->get('items')" class="mt-2" />
</div>

<div class="mt-6 border border-gray-200 rounded-lg p-4">
    <h3 class="text-sm font-semibold text-gray-900">Ringkasan Booking</h3>

    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-input-label for="total_duration_minutes" value="Total Durasi (Menit)" />
            <x-text-input
                id="total_duration_minutes"
                name="total_duration_minutes"
                type="number"
                class="mt-1 block w-full bg-gray-100"
                readonly
                :value="old('total_duration_minutes', $booking->total_duration_minutes ?? 0)"
                min="0"
                required
            />
            <x-input-error :messages="$errors->get('total_duration_minutes')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="subtotal" value="Subtotal (Rupiah)" />
            <x-text-input
                id="subtotal"
                name="subtotal"
                type="number"
                class="mt-1 block w-full bg-gray-100"
                readonly
                :value="old('subtotal', $booking->subtotal ?? 0)"
                min="0"
                step="0.01"
                required
            />
            <x-input-error :messages="$errors->get('subtotal')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="discount_type" value="Tipe Diskon" />
            <select
                id="discount_type"
                name="discount_type"
                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                required
            >
                <option value="nominal" @selected($selectedDiscountType === 'nominal')>Nominal (Rupiah)</option>
                <option value="percentage" @selected($selectedDiscountType === 'percentage')>Persentase (%)</option>
            </select>
            <x-input-error :messages="$errors->get('discount_type')" class="mt-2" />
        </div>

        <div id="discount_percent_wrapper" class="{{ $selectedDiscountType === 'percentage' ? '' : 'hidden' }}">
            <x-input-label for="discount_percent" value="Diskon (%)" />
            <x-text-input
                id="discount_percent"
                name="discount_percent"
                type="number"
                class="mt-1 block w-full"
                :value="$discountPercentValue"
                min="0"
                max="100"
                step="0.01"
            />
            <x-input-error :messages="$errors->get('discount_percent')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="discount_amount" value="Diskon (Rupiah)" />
            <x-text-input
                id="discount_amount"
                name="discount_amount"
                type="number"
                class="mt-1 block w-full"
                :value="old('discount_amount', $booking->discount_amount ?? 0)"
                min="0"
                step="0.01"
                required
            />
            <x-input-error :messages="$errors->get('discount_amount')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="total_amount" value="Total Bayar (Rupiah)" />
            <x-text-input
                id="total_amount"
                name="total_amount"
                type="number"
                class="mt-1 block w-full bg-gray-100"
                readonly
                :value="old('total_amount', $booking->total_amount ?? 0)"
                min="0"
                step="0.01"
                required
            />
            <x-input-error :messages="$errors->get('total_amount')" class="mt-2" />
        </div>
    </div>
</div>

<div class="mt-6">
    <x-input-label for="notes" value="Catatan (Opsional)" />
    <textarea
        id="notes"
        name="notes"
        rows="4"
        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
        placeholder="Catatan tambahan booking..."
    >{{ old('notes', $booking->notes ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
</div>

<div class="mt-8 flex items-center gap-3">
    <x-primary-button>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data Booking' }}</x-primary-button>
    <a href="{{ route('booking.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Batal</a>
</div>

<template id="booking-item-template">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 border border-gray-200 rounded-lg p-3 booking-item-row">
        <div class="md:col-span-5">
            <label class="block font-medium text-sm text-gray-700">Layanan</label>
            <select
                name="items[__INDEX__][service_id]"
                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm js-item-service"
                required
            >
                <option value="">- Pilih Layanan -</option>
                @foreach ($services as $serviceOption)
                    <option
                        value="{{ $serviceOption->id }}"
                        data-price="{{ (float) $serviceOption->price }}"
                        data-duration="{{ $serviceOption->duration_minutes }}"
                    >
                        {{ $serviceOption->service_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="block font-medium text-sm text-gray-700">Jumlah</label>
            <input
                type="number"
                name="items[__INDEX__][qty]"
                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm js-item-qty"
                min="1"
                value="1"
                required
            >
        </div>
        <div class="md:col-span-2">
            <label class="block font-medium text-sm text-gray-700">Durasi (menit)</label>
            <input
                type="number"
                name="items[__INDEX__][duration_minutes]"
                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm js-item-duration"
                min="1"
                value="0"
                required
            >
        </div>
        <div class="md:col-span-2">
            <label class="block font-medium text-sm text-gray-700">Harga</label>
            <input
                type="number"
                name="items[__INDEX__][price]"
                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm js-item-price"
                min="0"
                step="0.01"
                value="0"
                required
            >
        </div>
        <div class="md:col-span-1 flex items-end">
            <button type="button" class="text-red-600 hover:text-red-700 text-sm font-medium js-remove-item">Hapus</button>
        </div>
    </div>
</template>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('booking-items');
        const addButton = document.getElementById('add-booking-item');
        const template = document.getElementById('booking-item-template');
        const bookingDateInput = document.getElementById('booking_date');
        const bookingTimeInput = document.getElementById('booking_time');
        const staffSelect = document.getElementById('staff_id');
        const staffAvailabilityMessage = document.getElementById('staff-availability-message');
        const totalDurationInput = document.getElementById('total_duration_minutes');
        const customerNameInput = document.getElementById('customer_name');
        const customerSelectInput = document.getElementById('customer_id');
        const subtotalInput = document.getElementById('subtotal');
        const discountTypeInput = document.getElementById('discount_type');
        const discountPercentWrapper = document.getElementById('discount_percent_wrapper');
        const discountPercentInput = document.getElementById('discount_percent');
        const discountInput = document.getElementById('discount_amount');
        const totalAmountInput = document.getElementById('total_amount');
        const availabilityEndpoint = @json(route('booking.available-staff'));
        const initialStaffOptions = @json($staffOptionRows);
        const currentBookingId = @json($booking->id ?? null);
        let availabilityRequestToken = 0;
        let staffAvailabilityTimer = null;

        if (
            !container ||
            !addButton ||
            !template ||
            !totalDurationInput ||
            !subtotalInput ||
            !discountTypeInput ||
            !discountPercentWrapper ||
            !discountPercentInput ||
            !discountInput ||
            !totalAmountInput
        ) {
            return;
        }

        if (customerSelectInput && customerNameInput) {
            customerSelectInput.addEventListener('change', function () {
                const selectedOption = this.options[this.selectedIndex];
                if (!selectedOption || !selectedOption.value) {
                    return;
                }

                customerNameInput.value = selectedOption.textContent.trim();
            });
            if (window.jQuery && window.jQuery.fn && window.jQuery.fn.select2) {
                window.jQuery(customerSelectInput).select2({
                    width: '100%',
                    placeholder: '- Pilih Pelanggan -',
                    allowClear: true,
                });

                window.jQuery(customerSelectInput).on('select2:select', function () {
                    const selectedOption = this.options[this.selectedIndex];
                    if (!selectedOption || !selectedOption.value) {
                        return;
                    }

                    customerNameInput.value = selectedOption.textContent.trim();
                });
            }
        }

        const parseNumberValue = function (value) {
            const parsed = Number(value);

            return Number.isFinite(parsed) ? parsed : 0;
        };

        const normalizeMoney = function (value) {
            return Math.max(0, Math.round(value * 100) / 100);
        };

        const normalizePercent = function (value) {
            const percent = parseNumberValue(value);

            return Math.min(100, Math.max(0, percent));
        };

        const setStaffAvailabilityMessage = function (message) {
            if (staffAvailabilityMessage) {
                staffAvailabilityMessage.textContent = message;
            }
        };

        const updateStaffInputLockState = function () {
            if (!staffSelect || !bookingDateInput || !bookingTimeInput) {
                return true;
            }

            const hasDateAndTime = Boolean(bookingDateInput.value) && Boolean(bookingTimeInput.value);
            staffSelect.disabled = !hasDateAndTime;

            if (!hasDateAndTime) {
                setStaffAvailabilityMessage('Pilih tanggal dan jam booking terlebih dahulu untuk membuka pilihan kapster.');
            }

            return hasDateAndTime;
        };

        const renderStaffOptions = function (options, preferredValue) {
            if (!staffSelect) {
                return;
            }

            const selectedValue = String(preferredValue ?? staffSelect.value ?? '');
            staffSelect.innerHTML = '';

            const placeholderOption = document.createElement('option');
            placeholderOption.value = '';
            placeholderOption.textContent = '- Pilih Kapster -';
            staffSelect.appendChild(placeholderOption);

            options.forEach(function (staffOption) {
                const option = document.createElement('option');
                option.value = String(staffOption.id);
                option.textContent = staffOption.name;
                staffSelect.appendChild(option);
            });

            const hasSelectedOption = options.some(function (staffOption) {
                return String(staffOption.id) === selectedValue;
            });

            staffSelect.value = hasSelectedOption ? selectedValue : '';

            if (!staffSelect.value && options.length === 1) {
                staffSelect.value = String(options[0].id);
            }
        };

        const toggleDiscountInputs = function () {
            const isPercentageDiscount = discountTypeInput.value === 'percentage';
            discountPercentWrapper.classList.toggle('hidden', !isPercentageDiscount);
            discountInput.readOnly = isPercentageDiscount;
        };

        const recalculateTotalAmount = function () {
            const subtotal = parseNumberValue(subtotalInput.value);
            const isPercentageDiscount = discountTypeInput.value === 'percentage';
            let discount = Math.max(parseNumberValue(discountInput.value), 0);

            if (isPercentageDiscount) {
                const percent = normalizePercent(discountPercentInput.value);
                discountPercentInput.value = String(percent);
                discount = normalizeMoney((subtotal * percent) / 100);
                discountInput.value = String(discount);
            }

            const calculatedTotalAmount = normalizeMoney(subtotal - discount);

            totalAmountInput.value = String(calculatedTotalAmount);
        };

        const updateStaffAvailability = async function () {
            if (!bookingDateInput || !bookingTimeInput || !staffSelect) {
                return;
            }

            if (!updateStaffInputLockState()) {
                return;
            }

            const bookingDate = bookingDateInput.value;
            const bookingTime = bookingTimeInput.value;
            const durationMinutes = Math.max(parseInt(totalDurationInput.value || '0', 10), 0);
            const effectiveDurationMinutes = Math.max(durationMinutes, 1);

            if (!bookingDate || !bookingTime) {
                renderStaffOptions(initialStaffOptions, staffSelect.value);
                setStaffAvailabilityMessage('Pilih tanggal dan jam booking terlebih dahulu untuk membuka pilihan kapster.');
                return;
            }

            const requestToken = ++availabilityRequestToken;
            const params = new URLSearchParams({
                booking_date: bookingDate,
                booking_time: bookingTime,
                duration_minutes: String(effectiveDurationMinutes),
            });

            if (currentBookingId) {
                params.append('exclude_booking_id', String(currentBookingId));
            }

            setStaffAvailabilityMessage('Memuat kapster tersedia...');

            try {
                const response = await fetch(`${availabilityEndpoint}?${params.toString()}`, {
                    headers: {
                        Accept: 'application/json',
                    },
                });

                if (requestToken !== availabilityRequestToken) {
                    return;
                }

                if (!response.ok) {
                    throw new Error('Gagal memuat data kapster');
                }

                const payload = await response.json();
                const availableStaffs = Array.isArray(payload.staffs) ? payload.staffs : [];
                renderStaffOptions(availableStaffs, staffSelect.value);
                staffSelect.disabled = false;

                if (availableStaffs.length === 0) {
                    setStaffAvailabilityMessage('Tidak ada kapster tersedia pada jam dan durasi tersebut.');
                    return;
                }

                if (durationMinutes < 1) {
                    setStaffAvailabilityMessage(`Kapster aktif yang tersedia saat ini: ${availableStaffs.length} orang. Pilih layanan untuk menghitung durasi booking yang akurat.`);
                    return;
                }

                setStaffAvailabilityMessage(`Kapster tersedia: ${availableStaffs.length} orang.`);
            } catch (error) {
                if (requestToken !== availabilityRequestToken) {
                    return;
                }

                renderStaffOptions(initialStaffOptions, staffSelect.value);
                staffSelect.disabled = false;
                setStaffAvailabilityMessage('Gagal memuat kapster tersedia. Daftar kapster default ditampilkan.');
            }
        };

        const queueStaffAvailabilityUpdate = function () {
            if (staffAvailabilityTimer) {
                window.clearTimeout(staffAvailabilityTimer);
            }

            staffAvailabilityTimer = window.setTimeout(function () {
                updateStaffAvailability();
            }, 250);
        };

        const recalculateBookingTotals = function () {
            let calculatedDuration = 0;
            let calculatedSubtotal = 0;

            container.querySelectorAll('.booking-item-row').forEach(function (row) {
                const qtyInput = row.querySelector('.js-item-qty');
                const durationInput = row.querySelector('.js-item-duration');
                const priceInput = row.querySelector('.js-item-price');
                const qty = Math.max(parseInt(qtyInput?.value || '0', 10), 0);
                const duration = Math.max(parseInt(durationInput?.value || '0', 10), 0);
                const price = Math.max(parseNumberValue(priceInput?.value || '0'), 0);

                calculatedDuration += qty * duration;
                calculatedSubtotal += qty * price;
            });

            totalDurationInput.value = String(calculatedDuration);
            subtotalInput.value = String(normalizeMoney(calculatedSubtotal));
            recalculateTotalAmount();
            queueStaffAvailabilityUpdate();
        };

        const bindServiceAutoFill = function (scope) {
            scope.querySelectorAll('.js-item-service').forEach(function (select) {
                select.addEventListener('change', function () {
                    const row = this.closest('.booking-item-row');
                    const option = this.options[this.selectedIndex];

                    if (!row || !option) {
                        return;
                    }

                    const durationInput = row.querySelector('.js-item-duration');
                    const priceInput = row.querySelector('.js-item-price');
                    const duration = option.getAttribute('data-duration');
                    const price = option.getAttribute('data-price');

                    if (durationInput && duration !== null) {
                        durationInput.value = duration;
                    }

                    if (priceInput && price !== null) {
                        priceInput.value = price;
                    }

                    recalculateBookingTotals();
                });
            });
        };

        const bindRemoveButtons = function (scope) {
            scope.querySelectorAll('.js-remove-item').forEach(function (button) {
                button.addEventListener('click', function () {
                    const rows = container.querySelectorAll('.booking-item-row');
                    if (rows.length <= 1) {
                        return;
                    }

                    const row = this.closest('.booking-item-row');
                    if (row) {
                        row.remove();
                        recalculateBookingTotals();
                    }
                });
            });
        };

        bindServiceAutoFill(container);
        bindRemoveButtons(container);

        addButton.addEventListener('click', function () {
            const index = Number(container.dataset.nextIndex || 0);
            const html = template.innerHTML.replaceAll('__INDEX__', String(index));
            container.insertAdjacentHTML('beforeend', html);
            container.dataset.nextIndex = String(index + 1);

            const newRow = container.lastElementChild;
            if (newRow) {
                bindServiceAutoFill(newRow);
                bindRemoveButtons(newRow);
            }

            recalculateBookingTotals();
        });

        container.addEventListener('input', function (event) {
            if (
                event.target.matches('.js-item-qty') ||
                event.target.matches('.js-item-duration') ||
                event.target.matches('.js-item-price')
            ) {
                recalculateBookingTotals();
            }
        });

        discountTypeInput.addEventListener('change', function () {
            toggleDiscountInputs();
            recalculateTotalAmount();
        });
        discountPercentInput.addEventListener('input', recalculateTotalAmount);
        discountInput.addEventListener('input', recalculateTotalAmount);
        subtotalInput.addEventListener('input', recalculateTotalAmount);

        if (bookingDateInput) {
            bookingDateInput.addEventListener('change', queueStaffAvailabilityUpdate);
        }

        if (bookingTimeInput) {
            bookingTimeInput.addEventListener('change', queueStaffAvailabilityUpdate);
        }

        totalDurationInput.addEventListener('input', queueStaffAvailabilityUpdate);
        toggleDiscountInputs();
        updateStaffInputLockState();
        recalculateBookingTotals();
    });
</script>
