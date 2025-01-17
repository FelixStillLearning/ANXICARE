@extends('templates.layout')

@section('content')
<div class="max-w-4xl mx-auto py-6 space-y-6">
    <div class="bg-white rounded-lg shadow">
        <div class="p-6">
            <h2 class="text-2xl font-bold text-[#0C6D7A] mb-6">Catatan Konsultasi</h2>

            <form action="{{ route('consultation-notes.store') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Nama Pasien -->
                <div class="space-y-2">
                    <label for="patient_name" class="block text-sm text-gray-600">Nama Pasien</label>
                    <input 
                        type="text" 
                        id="patient_name" 
                        name="patient_name" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#57C5B6] focus:border-transparent"
                        placeholder="Masukkan nama pasien"
                        required
                    >
                    @error('patient_name')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Konsultasi -->
                <div class="space-y-2">
                    <label for="consultation_date" class="block text-sm text-gray-600">Tanggal Konsultasi</label>
                    <input 
                        type="date" 
                        id="consultation_date" 
                        name="consultation_date" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#57C5B6] focus:border-transparent"
                        required
                    >
                    @error('consultation_date')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Catatan Konsultasi -->
                <div class="space-y-2">
                    <label for="notes" class="block text-sm text-gray-600">Catatan Konsultasi</label>
                    <textarea 
                        id="notes" 
                        name="notes" 
                        rows="6" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#57C5B6] focus:border-transparent"
                        placeholder="Masukkan catatan konsultasi disini..."
                        required
                    ></textarea>
                    @error('notes')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end">
                    <button 
                        type="submit" 
                        class="px-6 py-2 bg-[#57C5B6] text-white rounded-md hover:bg-[#45a898] transition-colors duration-200"
                    >
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set default date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('consultation_date').value = today;

    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const notes = document.getElementById('notes').value.trim();
        const patientName = document.getElementById('patient_name').value.trim();

        if (!notes || !patientName) {
            e.preventDefault();
            alert('Semua field harus diisi');
        }
    });
});
</script>
@endpush
@endsection