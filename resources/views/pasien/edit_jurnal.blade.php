@extends('templates.layout')
@section('content')
<main>
    <div class="container mt-4">
        <h1>Edit Jurnal</h1>
        <form action="{{ route('jurnal.update', $jurnal->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" class="form-control" id="judul" name="judul" value="{{ $jurnal->judul }}" required>
            </div>
            <div class="mb-3">
                <label for="tingkat_mood" class="form-label">Tingkat Mood (1-10)</label>
                <input type="number" class="form-control" id="tingkat_mood" name="tingkat_mood" 
                       min="1" max="10" value="{{ $jurnal->tingkat_mood }}" required>
            </div>
            <div class="mb-3">
                <label for="catatan" class="form-label">Catatan</label>
                <textarea class="form-control" id="catatan" name="catatan" rows="3" required>{{ $jurnal->catatan }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="background-color: #50B5BF">Update Jurnal</button>
            <a href="{{ route('jurnal.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</main>
@endsection