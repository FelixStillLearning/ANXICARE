@extends('templates.layout')
@section('content')

<main>
    <div class="card mb-3">
        <h5 class="card-header">Metode Pembayaran</h5>
        <div class="card-body">
            @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
             @endif
        

            

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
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
                <input type="number" 
                       class="form-control @error('jumlah_bayar') is-invalid @enderror" 
                       id="jumlah_bayar" 
                       name="jumlah_bayar" 
                       value="{{ old('jumlah_bayar') }}">
                @if($errors->has('jumlah_bayar')) 
                    <div class="invalid-feedback">
                        {{ $errors->first('jumlah_bayar') }}
                    </div>
                @endif
                <input type="hidden" 
                       id="id_konsultasi" 
                       name="id_konsultasi" 
                       value="{{ $konsultasi->id }}">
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
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const jumlahBayarInput = document.getElementById('jumlah_bayar');
        const metodePembayaranSelect = document.querySelector('[name="metode_pembayaran"]');
        const form = document.querySelector('form');
        const totalAmount = {{ $psikolog->biaya_konsultasi * $konsultasi->durasi }};

        form.addEventListener('submit', function (event) {
            let isFormValid = true;

            // Validasi metode pembayaran
            if (!metodePembayaranSelect.value) {
                let feedback = metodePembayaranSelect.parentNode.querySelector('.invalid-feedback');
                if (!feedback) {
                    feedback = document.createElement('div');
                    feedback.className = 'invalid-feedback';
                    metodePembayaranSelect.parentNode.appendChild(feedback);
                }
                feedback.textContent = 'Metode pembayaran belum dipilih.';
                feedback.style.display = 'block';
                metodePembayaranSelect.classList.add('is-invalid');
                isFormValid = false;
            } else {
                let feedback = metodePembayaranSelect.parentNode.querySelector('.invalid-feedback');
                if (feedback) feedback.style.display = 'none';
                metodePembayaranSelect.classList.remove('is-invalid');
            }

            // Validasi jumlah bayar
            const inputAmount = parseFloat(jumlahBayarInput.value) || 0;
            if (inputAmount < totalAmount) {
                let feedback = jumlahBayarInput.parentNode.querySelector('.invalid-feedback');
                if (!feedback) {
                    feedback = document.createElement('div');
                    feedback.className = 'invalid-feedback';
                    jumlahBayarInput.parentNode.appendChild(feedback);
                }
                feedback.textContent = 'Jumlah pembayaran kurang dari total yang harus dibayar (Rp. ' +
                    totalAmount.toLocaleString('id-ID') + ')';
                feedback.style.display = 'block';
                jumlahBayarInput.classList.add('is-invalid');
                isFormValid = false;
            } else {
                let feedback = jumlahBayarInput.parentNode.querySelector('.invalid-feedback');
                if (feedback) feedback.style.display = 'none';
                jumlahBayarInput.classList.remove('is-invalid');
            }

            // Jika form tidak valid, cegah pengiriman
            if (!isFormValid) {
                event.preventDefault(); // Mencegah pengiriman form
            }
        });
    });


</script>
@endpush
@endsection