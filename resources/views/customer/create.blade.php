<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Customer</h2>
            <p class="text-sm text-gray-500 mt-1">Isi data customer baru untuk dipakai pada proses booking.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('customer.store') }}" class="p-6">
                    @csrf
                    @include('customer.partials.form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
