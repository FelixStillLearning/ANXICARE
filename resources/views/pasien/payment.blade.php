@extends('templates.layout')
@section('content')

<main>
    <div class="card mb-3" style="width: 18rem;">
        <h5 class="card-header">Metode Pembayaran</h5>
        <div class="card-body">
            <select class="form-select" aria-label="Default select example">
                <option selected>Open this select menu</option>
                <option value="1">One</option>
                <option value="2">Two</option>
                <option value="3">Three</option>
              </select>
              <br>
        <div class="d-flex justify-content-end">

            <a href="#" class="btn btn-primary">Go somewhere</a>
        </div>
        </div>
      </div>

</main>


    
@push('script')
    
@endpush
@endsection