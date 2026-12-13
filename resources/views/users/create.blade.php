<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah User</h2>
            <p class="text-sm text-gray-500 mt-1">Buat akun login baru dan tentukan role-nya.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('users.store') }}" class="p-6">
                    @csrf
                    @include('users.partials.form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
