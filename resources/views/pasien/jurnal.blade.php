@extends('templates.layout')
@section('content')
<main>
    <div class="header">
        <h1>Jurnal Saya</h1>
        <button class="tambah-btn">Tambah</button>
    </div>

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