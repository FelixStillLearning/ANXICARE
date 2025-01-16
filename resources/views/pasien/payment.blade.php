@extends('templates.layout')
@section('content')

<main>
    <div class="card mb-3">
        <h5 class="card-header">Metode Pembayaran</h5>
        <div class="card-body">
            <form action="{{ route('payment.store') }}" method="POST">
            @csrf
            <select class="form-select" name="metode_pembayaran" required>
                <option selected disabled>Pilih Metode Pembayaran</option>
                @foreach($metode_pembayaran as $metode)
                    <option value="{{ $metode }}">{{ $metode }}</option>
                @endforeach
                
            </select>
            <br>
            <div class="mb-3">
                <label for="jumlah_bayar" class="form-label d-flex align-items-start">Jumlah Bayar</label>
                <input type="number" class="form-control" id="jumlah_bayar" name="jumlah_bayar">
                <input type="number" class="form-control" id="id_konsultasi" name="id_konsultasi" value="{{ $konsultasi->id }}" hidden>
              </div>
              <br>
            <div class="text-end">
                <button type="submit" class="btn btn-primary" style="background-color: #14b8a6; border: none;">Bayar Sekarang</button>
            </div>
            </form>
        </div>
      </div>

      <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title d-flex align-items-start">Detail Pemesanan</h5>
            <div class="mb-2">
                <strong>Nama Pasien:</strong>
                <p>{{ $pasien->user->name }}</p>
            </div>
            <div class="mb-2">
                <strong>No. Konsultasi:</strong>
                <p>{{ $konsultasi->id }}</p>
            </div>
            <div class="mb-2">
                <strong>Lama Konsultasi:</strong>
                <p>{{ $konsultasi->durasi }} menit</p>
            </div>
            <div class="mb-2">
                <strong>Biaya Konsultasi:</strong>
                <p>Rp {{ number_format($psikolog->biaya_konsultasi, 0, ',', '.') }}</p>
            </div>
            <br>
            <br>
            <div class="mb-2">
                <strong style="color: #14b8a6">Total:</strong>
                <p style="color: #14b8a6">Rp {{ number_format($psikolog->biaya_konsultasi * $konsultasi->durasi, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

</main>


    
@push('script')
    
@endpush
@endsection