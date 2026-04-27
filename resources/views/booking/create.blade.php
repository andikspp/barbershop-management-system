<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buat Booking</h2>
            <p class="text-sm text-gray-500 mt-1">Input data booking baru untuk customer.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('booking.store') }}" class="p-6">
                    @csrf
                    @include('booking.partials.form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
