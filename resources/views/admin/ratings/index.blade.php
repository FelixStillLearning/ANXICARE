<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Ratings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4">
                        <a href="{{ route('admin.ratings.create') }}" class="bg-gray-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Add New Rating
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 bg-gray-50 text-left">Konsultasi</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left">Rating</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left">Komentar</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ratings as $rating)
                                <tr>
                                    <td class="px-6 py-4">{{ $rating->konsultasi->psikolog->user->name }} - {{ $rating->konsultasi->pasien->user->name }} - {{ $rating->konsultasi->tanggal_konsultasi }}</td>
                                    <td class="px-6 py-4">{{ $rating->rating }}</td>
                                    <td class="px-6 py-4">{{ $rating->komentar }}</td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('admin.ratings.edit', $rating) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                        <form class="inline-block ml-2" action="{{ route('admin.ratings.destroy', $rating) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>