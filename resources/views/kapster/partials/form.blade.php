@php
    $isEdit = isset($staff);
    $dayNames = [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];
    $existingSchedules = collect($staff->schedules ?? [])->keyBy('day_of_week');
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <x-input-label for="name" value="Nama Staff" />
        <x-text-input
            id="name"
            name="name"
            type="text"
            class="mt-1 block w-full"
            :value="old('name', $staff->name ?? '')"
            required
            maxlength="100"
            autofocus
        />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="phone" value="No. Telepon (Opsional)" />
        <x-text-input
            id="phone"
            name="phone"
            type="text"
            class="mt-1 block w-full"
            :value="old('phone', $staff->phone ?? '')"
            maxlength="30"
            placeholder="Contoh: 081234567890"
        />
        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
    </div>
</div>

<div class="mt-6">
    <input type="hidden" name="is_active" value="0">
    <label class="inline-flex items-center gap-2">
        <input
            type="checkbox"
            name="is_active"
            value="1"
            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
            @checked(old('is_active', $staff->is_active ?? true))
        >
        <span class="text-sm text-gray-700">Staff aktif</span>
    </label>
    <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
</div>

<div class="mt-8 border border-gray-200 rounded-lg p-4">
    <h3 class="text-sm font-semibold text-gray-900">Jadwal Kapster</h3>
    <p class="text-xs text-gray-500 mt-1">Atur hari kerja dan jam operasional kapster.</p>

    <div class="mt-4 space-y-3">
        @foreach ($dayNames as $day => $label)
            @php
                $schedule = $existingSchedules->get($day);
                $isWorking = old("schedules.$day.is_working", $schedule->is_working ?? false);
                $startTime = old("schedules.$day.start_time", isset($schedule->start_time) ? substr((string) $schedule->start_time, 0, 5) : null);
                $endTime = old("schedules.$day.end_time", isset($schedule->end_time) ? substr((string) $schedule->end_time, 0, 5) : null);
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-center border border-gray-100 rounded-md p-3">
                <div class="font-medium text-sm text-gray-800">{{ $label }}</div>

                <div>
                    <input type="hidden" name="schedules[{{ $day }}][day_of_week]" value="{{ $day }}">
                    <input type="hidden" name="schedules[{{ $day }}][is_working]" value="0">
                    <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                        <input
                            type="checkbox"
                            name="schedules[{{ $day }}][is_working]"
                            value="1"
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                            @checked($isWorking)
                        >
                        Hari kerja
                    </label>
                </div>

                <div>
                    <x-text-input
                        name="schedules[{{ $day }}][start_time]"
                        type="time"
                        class="block w-full"
                        :value="$startTime"
                    />
                </div>

                <div>
                    <x-text-input
                        name="schedules[{{ $day }}][end_time]"
                        type="time"
                        class="block w-full"
                        :value="$endTime"
                    />
                </div>
            </div>

            <x-input-error :messages="$errors->get('schedules.' . $day . '.start_time')" class="mt-1" />
            <x-input-error :messages="$errors->get('schedules.' . $day . '.end_time')" class="mt-1" />
        @endforeach
    </div>
</div>

<div class="mt-8 flex items-center gap-3">
    <x-primary-button>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Staff' }}</x-primary-button>
    <a href="{{ route('kapster.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Batal</a>
</div>
