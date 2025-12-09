<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Prijave studenata</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">
        @foreach($tasks as $task)
            <div class="mb-6 border p-4 rounded">
                <h3>{{ $task->title_hr }} / {{ $task->title_en }}</h3>

                @if($task->acceptedStudent)
                    <p class="text-green-600">Tema je zauzeta od strane: {{ $task->acceptedStudent->name }}</p>
                @endif

                <h4 class="mt-2 font-semibold">Prijavljeni studenti:</h4>
                @if($task->students->count())
                    <ul>
                        @foreach($task->students as $student)
                            <li class="mb-1 flex justify-between items-center">
                                <span>{{ $student->name }} ({{ $student->email }})</span>

                                @if(!$task->acceptedStudent)
                                    <form action="{{ route('tasks.accept', [$task->id, $student->id]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600">
                                            Prihvati
                                        </button>
                                    </form>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p>Nema prijava.</p>
                @endif
            </div>
        @endforeach
    </div>
</x-app-layout>
