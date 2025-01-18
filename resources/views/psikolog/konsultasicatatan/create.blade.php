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
                    >
                </div>

                <!-- Judul Catatan -->
                <div class="space-y-2">
                    <label for="title" class="block text-sm text-gray-600">Judul Catatan</label>
                    <input 
                        type="text" 
                        id="title" 
                        name="title" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#57C5B6] focus:border-transparent"
                        placeholder="Masukkan judul catatan"
                    >
                </div>

                <!-- Deskripsi Catatan -->
                <div class="space-y-2">
                    <label for="description" class="block text-sm text-gray-600">Deskripsi Catatan</label>
                    <textarea 
                        id="description" 
                        name="description" 
                        rows="4" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#57C5B6] focus:border-transparent"
                        placeholder="Masukkan deskripsi catatan"
                    ></textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-[#57C5B6] text-white px-4 py-2 rounded-md hover:bg-[#45a898] transition-colors duration-200">
                        Simpan Catatan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection