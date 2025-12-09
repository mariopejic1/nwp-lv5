<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ __('Dostupne teme') }}</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">
        @if(session('success'))
            <div class="text-green-600 mb-4">{{ session('success') }}</div>
        @endif

        @if($tasks->count())
            <ul>
                @foreach($tasks as $task)
                    <li class="mb-2 border p-3 rounded">
                        <strong>{{ $task->title_hr }} / {{ $task->title_en }}</strong>
                        <p>{{ $task->description }}</p>
                        <form action="{{ route('tasks.apply', $task) }}" method="POST" class="mt-2">
                            @csrf
                            <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded">Prijavi se</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @else
            <p>Nema dostupnih tema.</p>
        @endif
    </div>
</x-app-layout>
