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
@else
    
@endif
