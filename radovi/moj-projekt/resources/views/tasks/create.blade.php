<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('tasks.add_task') }}
        </h2>

        
        <div>
            <a href="{{ route('lang.switch', 'hr') }}" class="mr-2">HR</a>
            <a href="{{ route('lang.switch', 'en') }}">EN</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if ($errors->any())
                    <div class="mb-4">
                        <ul class="text-red-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('tasks.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block mb-1">{{ __('tasks.title_hr') }}</label>
                        <input type="text" name="title_hr" class="border rounded w-full px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block mb-1">{{ __('tasks.title_en') }}</label>
                        <input type="text" name="title_en" class="border rounded w-full px-3 py-2">
                    </div>
                    <div class="mb-4">
                        <label class="block mb-1">{{ __('tasks.description') }}</label>
                        <textarea name="description" class="border rounded w-full px-3 py-2"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block mb-1">{{ __('tasks.study_type') }}</label>
                        <select name="study_type" class="border rounded w-full px-3 py-2">
                            <option value="stručni">Stručni</option>
                            <option value="preddiplomski">Preddiplomski</option>
                            <option value="diplomski">Diplomski</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        {{ __('tasks.submit') }}
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
