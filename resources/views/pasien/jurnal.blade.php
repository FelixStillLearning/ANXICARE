@extends('templates.layout')
@section('content')
<main>
    <div class="header">
        <h1>Jurnal Saya</h1>
        <button type="button" class="tambah-btn"><a href="/tambah_jurnal" class="link-light link-underline-opacity-0">Tambah</a></button>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

    @foreach ($jurnal as $j)
        
    <div class="card" style="width: 18rem;">
        <div class="card-body">
            <div class="d-flex align-items-start flex-column">
                <h5 class="card-title">{{ $j->judul }}</h5>
                <h6 class="card-subtitle mb-2 text-body-secondary">{{ $j->tanggal }}</h6>
            </div>
          <p class="card-text text-start"><strong>Tingkat Mood:</strong>{{ $j->tingkat_mood }}</p>
          <p class="card-text">{{ $j->catatan }}</p>
          <div class="d-flex justify-content-end gap-2">
              <a href="#" class="card-link" style="color: #50B5BF;">Ubah</a>
              <a href="#" class="link-danger link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">Hapus</a>
          </div>
        </div>
    </div>
    <br>
    <br>
    @endforeach

</main>

@push('script')
    
@endpush
@endsection