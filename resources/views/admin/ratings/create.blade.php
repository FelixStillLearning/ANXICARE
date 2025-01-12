<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Rating') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.ratings.store') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="id_konsultasi" class="block text-sm font-medium text-gray-700">Konsultasi</label>
                            <select name="id_konsultasi" id="id_konsultasi" class="mt-1 block w-full rounded-md border-gray-300" required>
                                @foreach($konsultasis as $konsultasi)
                                    <option value="{{ $konsultasi->id }}">{{ $konsultasi->psikolog->user->name }} - {{ $konsultasi->pasien->user->name }} - {{ $konsultasi->tanggal_konsultasi }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="rating" class="block text-sm font-medium text-gray-700">Rating</label>
                            <input type="number" name="rating" id="rating" class="mt-1 block w-full rounded-md border-gray-300" min="1" max="5" required>
                        </div>

                        <div class="mb-4">
                            <label for="komentar" class="block text-sm font-medium text-gray-700">Komentar</label>
                            <textarea name="komentar" id="komentar" class="mt-1 block w-full rounded-md border-gray-300"></textarea>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <button type="submit" class="bg-gray-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Create Rating
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>