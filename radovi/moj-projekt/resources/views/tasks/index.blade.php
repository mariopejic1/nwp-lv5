<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Radovi koje ste dodali') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Poruka uspjeha --}}
                @if(session('success'))
                    <div class="mb-4 text-green-600">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Link za dodavanje novog rada --}}
                <div class="mb-4">
                    <a href="{{ route('tasks.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        Dodaj novi rad
                    </a>
                </div>

                {{-- Tabela radova --}}
                <table class="w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">Naziv HR</th>
                            <th class="border p-2">Naziv EN</th>
                            <th class="border p-2">Zadatak</th>
                            <th class="border p-2">Tip studija</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                            <tr>
                                <td class="border p-2">{{ $task->title_hr }}</td>
                                <td class="border p-2">{{ $task->title_en }}</td>
                                <td class="border p-2">{{ $task->description }}</td>
                                <td class="border p-2">{{ $task->study_type }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="border p-2 text-center">Nema dodanih radova.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
