@extends('templates.layout')
@section('content')
<main>
    <div class="header">
        <h1>Jurnal Saya</h1>
        <button class="tambah-btn">Tambah</button>
    </div>

    <div class="card" style="width: 18rem;">
        <div class="card-body">
            <div class="d-flex align-items-start flex-column">
                <h5 class="card-title">Card title</h5>
                <h6 class="card-subtitle mb-2 text-body-secondary">Card subtitle</h6>
            </div>
          <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
          <div class="d-flex justify-content-end gap-2">
              <a href="#" class="card-link" style="color: #50B5BF;">Ubah</a>
              <a href="#" class="link-danger link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover">Hapus</a>
          </div>
        </div>
    </div>

</main>

@push('script')
    
@endpush
@endsection