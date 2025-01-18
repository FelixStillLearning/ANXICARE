@if (Auth()->user()->role == 'pasien')
@extends('templates.layout')
@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Breadcrumb -->

        <div class="col-lg-4 col-md-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="position-relative">
                    <img src="{{ asset('img/5-Kursus-Digital-Marketing-Online-untuk-Meningkatkan-Keterampilanmu-1-scaled-1.jpg') }}" alt="{{ $psikolog->user->name }}" 
                         class="card-img-top" style="height: 300px; width: 100%; object-fit: cover; border-radius: 8px;">
                    <div class="position-absolute bottom-0 start-0 w-100 p-4" 
                         style="background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);">
                        <h2 class="text-white mb-1">{{ $psikolog->user->name }}, {{ $psikolog->gelar }}</h2>
                        <p class="text-white-50 mb-0">Psikolog Klinis</p>
                    </div>
                </div>
                <div class="card-body text-center p-4">
                    <div class="d-grid gap-3">
                        <button type="button" data-bs-toggle="modal" data-bs-target="#exampleModal" class="btn btn-lg btn-primary" style="background-color: #14b8a6; border: none;">
                            <i class="far fa-calendar-alt me-2"></i> Jadwalkan Konsultasi
                        </button>
                        
                        <p class="text-muted mb-0">
                            <i class="fas fa-tag me-2"></i>
                            Biaya Konsultasi: Rp {{ number_format($psikolog->biaya_konsultasi, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Jadwalkan Konsultasi</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('konsul.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                              <label for="exampleInputEmail1" class="form-label">Nama</label>
                              <input type="text" class="form-control" id="{{ $pasien->user->name }}" value="{{ $pasien->user->name }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" id="tanggal_konsultasi" name="tanggal_konsultasi">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Lama Konsultasi</label>
                                <input type="number" class="form-control" id="durasi" name="durasi">
                              </div>
                            <div class="mb-3">
                                <label for="exampleFormControlTextarea1" class="form-label">Keluhan</label>
                                <textarea class="form-control" id="keluhan_awal" name="keluhan_awal" rows="3"></textarea>
                            </div>
                            <input type="text" name="id_psikolog" hidden value="{{ $psikolog->id }}">
                            <input type="text" name="id_pasien" hidden value="{{ $pasien->id }}">
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary" style="background-color: #14b8a6; border: none;">Konfirmasi</button>
                            </div>
                          </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background-color: #E2F6F6; border: none;">Tutup</button>
                        <button type="button" class="btn btn-primary" style="background-color: #14b8a6; border: none;">Simpan Perubahan</button>
                    </div>
                </div>
            </div>
        </div>

        

        <!-- Details Section -->
        <div class="col-lg-8 col-md-7 mt-4 mt-md-0">
            <!-- Specializations -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-4" style="color: #006666;">Spesialisasi</h3>
                    <div class="p-3 rounded-4" style="background-color: #e6f4f1;">
                        <h6 class="mb-0" style="color: #14b8a6;">{{ $psikolog->spesialisasi }}</h6>
                    </div>
                </div>
            </div>

            <!-- About & Experience -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-4" style="color: #006666;">Pengalaman</h3>
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle p-3 me-3" style="background-color: #e6f4f1;">
                            <i class="fas fa-briefcase" style="color: #14b8a6;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0">{{ $psikolog->pengalaman_tahun }} Tahun Pengalaman</h5>
                            <p class="text-muted mb-0">Sebagai Psikolog Klinis</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Location -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-4" style="color: #006666;">Lokasi Praktik</h3>
                    <div class="d-flex align-items-start">
                        <div class="rounded-circle p-3 me-3" style="background-color: #e6f4f1;">
                            <i class="fas fa-map-marker-alt" style="color: #14b8a6;"></i>
                        </div>
                        <div>
                            <p class="mb-0">{{ $psikolog->alamat }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('script')
    
@endpush
@endsection
@elseif(Auth()->user()->role == "psikolog")
@extends('templates.layout')
    @section('content')
    <div class="space-y-8">
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Total Pasien Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-gray-500 text-sm">Total Pasien</h3>
                <div class="mt-2">
                    <p class="text-4xl font-semibold text-[#0C6D7A]">
                        {{ $totalPasien ?? '24' }}
                    </p>
                </div>
            </div>

            <!-- Konsultasi Hari Ini Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-gray-500 text-sm">Konsultasi Hari Ini</h3>
                <div class="mt-2">
                    <p class="text-4xl font-semibold text-[#0C6D7A]">
                        {{ $konsultasiHariIni ?? '3' }}
                    </p>
                </div>
            </div>

            <!-- Rating Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-gray-500 text-sm">Rating</h3>
                <div class="mt-2">
                    <p class="text-4xl font-semibold text-[#0C6D7A]">
                        {{ number_format($rating ?? 4.8, 1) }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Quick Access Section -->
        <div class="space-y-4">
        <h2 class="text-xl font-semibold text-[#0C6D7A]">Akses Cepat</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Daftar Pasien Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="bg-[#0C6D7A] p-2 rounded">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <h3 class="ml-4 text-lg font-medium">Daftar Pasien</h3>
                    </div>
                    <p class="text-gray-600">Kelola dan pantau data pasien dengan mudah untuk mendukung proses konsultasi yang lebih efektif.</p>
                    {{-- <a href="{{ route('psikolog.pasien') }}" class="inline-block"> --}}
                        <button class="bg-[#0C6D7A] text-white px-4 py-2 rounded hover:bg-[#095A66] transition">
                            Lihat Daftar Pasien
                        </button>
                    </a>
                </div>
            </div>

            <!-- Catatan Konsultasi Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="bg-[#0C6D7A] p-2 rounded">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="ml-4 text-lg font-medium">Catatan Konsultasi Pasien</h3>
                    </div>
                    <p class="text-gray-600">Pantau dan kelola riwayat konsultasi untuk memahami perkembangan pasien secara menyeluruh.</p>
                    {{-- <a href="{{ route('psikolog.konsultasi') }}" class="inline-block"> --}}
                        <button class="bg-[#0C6D7A] text-white px-4 py-2 rounded hover:bg-[#095A66] transition">
                            Lihat Catatan Konsultasi
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </div>

        <!-- Upcoming Consultations Section -->
        <div class="space-y-4">
            <h2 class="text-xl font-semibold text-[#0C6D7A]">Jadwal Konsultasi Mendatang</h2>
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pasien</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($upcomingConsultations ?? [] as $consultation)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ is_object($consultation) ? $consultation->patient_name : '' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $consultation->date }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $consultation->time }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    {{ $consultation->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <a href="#" class="text-[#0C6D7A] hover:text-[#095A66]">Detail</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                Tidak ada jadwal konsultasi mendatang
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endsection
@endif