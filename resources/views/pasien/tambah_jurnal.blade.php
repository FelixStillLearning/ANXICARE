@extends('templates.layout')
@section('content')
<div class="journal-container">
    <form method="POST" action="{{ route('jurnal.store') }}" id="journalForm">
        @csrf
        <div class="content-wrapper">
            <!-- Bagian Kiri - Editor Journal -->
            <div class="journal-editor">
                <div class="editor-header">
                    <input type="text" name="judul" class="title-input" placeholder="Judul">
                    <div class="toolbar">
                        <select class="font-select">
                            <option>Poppins</option>
                        </select>
                        <select class="size-select">
                            <option>12px</option>
                        </select>
                        <button type="button" class="toolbar-btn"><i class="fas fa-bold"></i></button>
                        <button type="button" class="toolbar-btn"><i class="fas fa-italic"></i></button>
                        <button type="button" class="toolbar-btn"><i class="fas fa-underline"></i></button>
                        <button type="button" class="toolbar-btn"><i class="fas fa-list"></i></button>
                        <button type="button" class="toolbar-btn"><i class="fas fa-list-ol"></i></button>
                    </div>
                </div>
                <div class="editor-content" id="editorContent" contenteditable="true">
                    Tulis apa yang kamu rasakan hari ini di sini...
                </div>
                <input type="hidden" name="catatan" id="catatanInput">
            </div>

            <!-- Bagian Kanan - Mood Section -->
            <div class="mood-section">
                <h2 class="mood-title">Tingkat Mood</h2>
                <input type="number" name="tingkat_mood" class="mood-input" placeholder="Masukkan angka 1-10" min="1" max="10">
                
                <h3 class="mood-subtitle">Tuliskan Keluh Kesahmu</h3>
                <div class="mood-illustration">
                    <img src="{{ asset('img/pusing.png') }}" alt="Mood Illustration">
                </div>
                <p class="mood-description">
                    Luapkan segala perasaanmu di sini.<br>
                    Jurnal ini adalah ruang pribadimu untuk<br>
                    menulis dan mencurahkan isi hati.
                </p>
                <button type="submit" class="save-button">Simpan</button>
            </div>
        </div>
    </form>
</div>

<style>
.journal-container {
    max-width: 1200px;
    margin: 20px auto;
    padding: 20px;
}

.content-wrapper {
    display: flex;
    gap: 30px;
}

.journal-editor {
    flex: 1;
    border: 2px solid #48B8B0;
    border-radius: 8px;
    padding: 20px;
}

.editor-header {
    margin-bottom: 20px;
}

.title-input {
    width: 100%;
    font-size: 24px;
    padding: 8px;
    border: none;
    outline: none;
    margin-bottom: 5px;
}

.date-info {
    color: #666;
    font-size: 14px;
    margin-bottom: 10px;
}

.toolbar {
    display: flex;
    gap: 10px;
    padding: 10px 0;
    border-bottom: 1px solid #ddd;
}

.toolbar select, .toolbar-btn {
    padding: 5px 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    background: white;
}

.editor-content {
    min-height: 400px;
    padding: 15px;
    margin-top: 15px;
}

.mood-section {
    width: 600px;
}

.mood-title {
    color: #006757;
    font-size: 20px;
    margin-bottom: 15px;
}

.mood-input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    margin-bottom: 20px;
}

.mood-subtitle {
    text-align: center;
    margin: 20px 0;
}

.mood-illustration {
    text-align: center;
    margin: 20px 0;
}

.mood-illustration img {
    max-width: 550px;
    max-height: 500px;
}

.mood-description {
    text-align: center;
    color: #666;
    line-height: 1.5;
    margin: 20px 0;
}

.save-button {
    width: 100%;
    padding: 12px;
    background-color: #48B8B0;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
}

.save-button:hover {
    background-color: #3a9b94;
}

/* Responsive Design */
@media (max-width: 768px) {
    .content-wrapper {
        flex-direction: column;
        gap: 20px;
    }

    .mood-section {
        width: 100%;
    }

    .mood-illustration img {
        max-width: 100%;
        height: auto;
    }

    .journal-editor {
        padding: 15px;
    }

    .toolbar {
        flex-wrap: wrap;
        gap: 5px;
    }
}

@media (max-width: 480px) {
    .title-input {
        font-size: 18px;
    }

    .mood-title {
        font-size: 18px;
    }

    .save-button {
        font-size: 14px;
    }
}
</style>

@push('script')
<script>
document.getElementById('journalForm').addEventListener('submit', function(e) {
    const content = document.getElementById('editorContent').innerHTML;
    document.getElementById('catatanInput').value = content;
});

// Menghitung jumlah karakter
document.getElementById('editorContent').addEventListener('input', function() {
    const charCount = this.textContent.length;
    document.querySelector('.date-info').textContent = 
        `15 Januari 2025 | ${charCount} karakter`;
});
</script>
@endpush
@endsection
