@extends('templates.layout')

@section('content')
<div class="space-y-6 py-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-[#0C6D7A]">Catatan Konsultasi</h1>
        
        <!-- Add New Note Button -->
        <button class="bg-[#57C5B6] text-white px-4 py-2 rounded-md hover:bg-[#45a898] transition-colors duration-200 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Catatan Baru
        </button>
    </div>

    <!-- Consultation Notes List -->
    <div class="space-y-4">
        @forelse($consultationNotes as $note)
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4">
            <h2 class="text-lg font-semibold text-[#0C6D7A]">{{ $note->title }}</h2>
            <p class="text-gray-600">{{ $note->description }}</p>
            <div class="flex justify-end mt-4">
                <a href="{{ route('consultationNotes.show', $note->id) }}" class="text-[#57C5B6] hover:underline">Lihat Detail</a>
            </div>
        </div>
        @empty
        <p class="text-gray-500">Tidak ada catatan konsultasi yang tersedia.</p>
        @endforelse
    </div>
</div>
@endsection