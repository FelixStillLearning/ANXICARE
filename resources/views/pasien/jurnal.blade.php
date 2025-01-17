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

    <div class="container">
        <div class="row row-cols-1 row-cols-md-3 g-4">
            @foreach ($jurnal as $j)
            <div class="col">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-start flex-column">
                            <h5 class="card-title">{{ $j->judul }}</h5>
                            <h6 class="card-subtitle mb-2 text-body-secondary">{{ $j->tanggal }}</h6>
                        </div>
                        <p class="card-text text-start"><strong>Tingkat Mood:</strong>{{ $j->tingkat_mood }}</p>
                        <p class="card-text">{{ $j->catatan }}</p>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('jurnal.edit', $j->id) }}" class="card-link" style="color: #50B5BF;">Ubah</a>
                            <form action="{{ route('jurnal.destroy', $j->id) }}" method="POST" class="d-inline" 
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus jurnal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger link-danger link-underline-opacity-25 link-underline-opacity-100-hover p-0" style="background-color: #fff">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</main>

@push('script')
@endpush
@endsection