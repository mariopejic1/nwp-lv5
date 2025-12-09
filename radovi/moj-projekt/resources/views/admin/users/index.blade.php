<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Upravljanje korisnicima') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h1 class="text-lg font-bold mb-4">Korisnici</h1>

                @if(session('success'))
                    <p class="text-green-600 mb-4">{{ session('success') }}</p>
                @endif

                <table class="min-w-full border border-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-4 py-2">Ime</th>
                            <th class="border px-4 py-2">Email</th>
                            <th class="border px-4 py-2">Uloga</th>
                            <th class="border px-4 py-2">Promijeni ulogu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td class="border px-4 py-2">{{ $user->name }}</td>
                            <td class="border px-4 py-2">{{ $user->email }}</td>
                            <td class="border px-4 py-2">{{ $user->role }}</td>
                            <td class="border px-4 py-2">
                                @if($user->id !== auth()->id()) {{-- Sakrij formu za vlastitog admina --}}
                                <form action="{{ route('admin.users.updateRole', $user) }}" method="POST" class="flex space-x-2">
                                    @csrf
                                    <select name="role" class="border rounded px-2 py-1">
                                        <option value="student" @selected($user->role=='student')>Student</option>
                                        <option value="nastavnik" @selected($user->role=='nastavnik')>Nastavnik</option>
                                    </select>
                                    <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                                        Spremi
                                    </button>
                                </form>
                                @else
                                    <span class="text-gray-500 italic">Ne možeš mijenjati svoju ulogu</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
