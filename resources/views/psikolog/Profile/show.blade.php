@extends('templates.layout')

@section('content')
<div class="min-h-screen">
    <!-- Banner Section -->
    <div class="bg-[#57C5B6] h-48 relative">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Profile Image -->
            <div class="absolute -bottom-16">
                <div class="relative">
                    <img 
                        src="{{ $psikolog->profile_image ?? asset('default-avatar.jpg') }}" 
                        alt="Profile Picture" 
                        class="w-32 h-32 rounded-full border-4 border-white shadow-lg object-cover"
                    >
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Content -->
    <div class="max-w-7xl mx-auto px-4 pt-20 pb-8">
        <div class="flex justify-between items-start mb-8">
            <div>
                <h1 class="text-3xl font-bold text-[#0C6D7A]">{{ $psikolog->name }}, {{ $psikolog->gelar }}</h1>
            </div>
            <button class="bg-[#57C5B6] text-white px-4 py-2 rounded-md hover:bg-[#45a898] transition-colors duration-200">
                Ubah Profil
            </button>
        </div>

        <!-- Profile Details -->
        <div class="bg-[#E2F6F6] rounded-lg p-6 mb-8">
            <h2 class="text-xl font-semibold text-[#0C6D7A] mb-4">Profil Saya</h2>
            <div class="grid grid-cols-1 gap-4">
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-gray-600">Nama lengkap</div>
                    <div class="col-span-2">: {{ $psikolog->name }}, {{ $psikolog->gelar }}</div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-gray-600">Tanggal lahir</div>
                    <div class="col-span-2">: {{ $psikolog->tanggal_lahir }}</div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-gray-600">Jenis Kelamin</div>
                    <div class="col-span-2">: {{ $psikolog->jenis_kelamin }}</div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-gray-600">Alamat</div>
                    <div class="col-span-2">: {{ $psikolog->alamat }}</div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-gray-600">No. Handphone</div>
                    <div class="col-span-2">: {{ $psikolog->phone }}</div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-gray-600">Email</div>
                    <div class="col-span-2">: {{ $psikolog->email }}</div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-gray-600">Spesialisasi</div>
                    <div class="col-span-2">: {{ $psikolog->spesialisasi }}</div>
                </div>
            </div>
        </div>

        <!-- Today's Consultations -->
        <div class="bg-[#E2F6F6] rounded-lg p-6">
            <h2 class="text-xl font-semibold text-[#0C6D7A] mb-4">Konsultasi Hari Ini</h2>
            <div class="space-y-4">
                @forelse($todayConsultations as $consultation)
                <div class="flex justify-between items-center bg-white p-4 rounded-lg">
                    <div>
                        <h3 class="font-medium">Sesi dengan {{ $consultation->patient_name }}</h3>
                        <p class="text-sm text-gray-600">Konseling {{ $consultation->type }} - {{ $consultation->method }}</p>
                    </div>
                    <div class="bg-[#57C5B6] text-white px-3 py-1 rounded text-sm">
                        {{ $consultation->time_start }} - {{ $consultation->time_end }}
                    </div>
                </div>
                @empty
                <p class="text-gray-500">Tidak ada konsultasi hari ini</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .profile-grid {
        display: grid;
        grid-template-columns: auto 1fr;
        gap: 1rem;
        align-items: center;
    }
</style>
@endpush
@endsection