@extends('templates.layout')
@section('content')
<main style="background-color: #ffff">
    <h1 class="text-center" style="color: #14b8a6; padding-top: 30px">Pembayaran Berhasil</h1>
    <h4 class="text-center" style="padding-top: 15px">Selamat! Pembayaranmu telah berhasil diverifikasi.</h4>
    <h4 class="text-center">Yuk, lanjut proses konsultasimu dengan menekan tombol di bawah ini.</h4>

    <img class="mx-auto d-block" src="{{ asset('img/tax.jpg') }}" alt="">
    <br>
    <div class="d-grid gap-2 col-6 mx-auto">
        <button class="btn btn-primary" style="background-color: #14b8a6; border: none" type="button"><a href="/jadwal_konsul">Mulai Konsultasi</a></button>
    </div>

</main>

@push('script')
    
@endpush
@endsection