<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">{{ $task->title_hr }} / {{ $task->title_en }}</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">
        @if($acceptedStudent)
            <p class="text-green-600">Tema je zauzeta od strane: {{ $acceptedStudent->name }}</p>
        @endif

        <h3 class="mt-4 mb-2 font-semibold">Prijavljeni studenti:</h3>
        @if($students->count())
            <ul>
                @foreach($students as $student)
                    <li class="mb-2 flex justify-between items-center border p-2 rounded">
                        <span>{{ $student->name }} ({{ $student->email }})</span>
                        @if(!$acceptedStudent)
                            <form action="{{ route('tasks.accept', ['task' => $task, 'student' => $student->id]) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded">Prihvati</button>
                            </form>
                        @endif
                    </li>
                @endforeach
            </ul>
        @else
            <p>Nema prijava za ovaj rad.</p>
        @endif
    </div>
</x-app-layout>
