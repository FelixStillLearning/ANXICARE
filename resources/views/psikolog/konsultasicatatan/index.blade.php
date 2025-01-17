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
        <div class="bg-white rounded-lg shadow-sm border border-gray-100">
            <div class="p-4">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h3 class="font-semibold text-lg text-[#0C6D7A]">{{ $note->patient_name }}</h3>
                        <p class="text-sm text-gray-500 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            {{ $note->consultation_date }}
                        </p>
                    </div>
                    
                    <div class="flex space-x-2">
                        <!-- Edit Button -->
                        <button class="text-[#57C5B6] hover:text-[#45a898] transition-colors duration-200" 
                                onclick="editNote({{ $note->id }})">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                        
                        <!-- Delete Button -->
                        <button class="text-red-500 hover:text-red-600 transition-colors duration-200"
                                onclick="deleteNote({{ $note->id }})">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <div class="prose max-w-none">
                    <p class="text-gray-600 text-sm">{{ $note->content }}</p>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-lg shadow-sm p-6 text-center">
            <p class="text-gray-500">Belum ada catatan konsultasi</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($consultationNotes->hasPages())
    <div class="mt-4">
        {{ $consultationNotes->links() }}
    </div>
    @endif
</div>

@push('scripts')
<script>
    function editNote(noteId) {
        // Implement edit functionality
        window.location.href = `/consultation-notes/${noteId}/edit`;
    }

    function deleteNote(noteId) {
        if (confirm('Apakah Anda yakin ingin menghapus catatan ini?')) {
            // Implement delete functionality
            fetch(`/consultation-notes/${noteId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                }
            });
        }
    }
</script>
@endpush
@endsection