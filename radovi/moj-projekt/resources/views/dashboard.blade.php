<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>

        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>

            @if(auth()->user()->role === 'admin')
                <div class="mt-4">
                    <a href="{{ route('admin.users') }}" class="text-blue-600 underline">
                        Uredi uloge korisnika
                    </a>
                </div>
            @endif

            @if(auth()->user()->role === 'nastavnik')
                <div class="mt-4">
                    <a href="{{ route('tasks.create') }}" class="text-green-600 underline">
                        Dodaj rad
                    </a>
                </div>
            @endif

                        @if(auth()->user()->role === 'student')
                <div class="mt-4">
                    <a href="{{ route('tasks.available') }}" class="text-purple-600 underline">
                        Pregledaj dostupne teme
                    </a>
                </div>
            @endif

            @if(auth()->user()->role === 'nastavnik')
            <div class="mt-4">
                <a href="{{ route('tasks.applicantsList') }}" class="text-orange-600 underline">
                    Pregled prijava studenata
                </a>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
