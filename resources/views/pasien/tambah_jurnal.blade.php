@extends('templates.layout')
@section('content')
<div class="containerJ">
    <div class="journal-editor">
        <div class="editor-header">
            <input type="text" placeholder="Judul" style="width: 100%; font-size: 18px; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            <div class="toolbar">
                <select>
                    <option>Poppins</option>
                </select>
                <select>
                    <option>12px</option>
                </select>
                <button><i class="fas fa-bold"></i></button>
                <button><i class="fas fa-italic"></i></button>
                <button><i class="fas fa-list"></i></button>
                <button><i class="fas fa-list-ol"></i></button>
            </div>
        </div>
        <div class="editor-content" contenteditable="true">
            Tulis apa yang kamu rasakan hari ini di sini...
        </div>
    </div>

    <div class="mood-section">
        <div class="mood-title">Tingkat Mood</div>
        <input type="number" class="mood-input" placeholder="Masukkan angka 1-10" min="1" max="10">
        
        <div class="d-flex justify-content-center mood-title">Tuliskan Keluh Kesahmu</div>
        <div class="mood-illustration">
            <img src="{{ asset('img/pusing.png') }}" alt="Mood Illustration">
        </div>
        <div class="mood-description">
            Luapkan segala perasaanmu di sini.<br>
            Jurnal ini adalah ruang pribadimu untuk<br>
            menulis dan mencurahkan isi hati.
        </div>
        <button class="save-button">Simpan</button>
    </div>
</div>

@push('script')
    
@endpush
@endsection