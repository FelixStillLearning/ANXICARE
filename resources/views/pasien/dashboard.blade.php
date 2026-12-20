@extends('templates.layout')
@section('content')
<section class="hero">
    <div class="hero-content">
        <h1>
            Temukan <span class="highlight">Ketenangan</span>,<br>
            Mulai Perjalanan<br>
            <span class="highlight">Kesehatan Mentalmu</span>
        </h1>
        <p>
            Dalam setiap badai pikiran yang menggelayut, ada pelangi yang
            menunggu untuk ditemukan. Kami hadir sebagai partner setiamu,
            mendengar tanpa menghakimi, memahami tanpa membatasi,
            dan mendampingi setiap langkahmu menuju kesehatan mental
            yang lebih baik. Karena kamu layak untuk bahagia.
        </p>
        <button class="cta-button" type="button"><a href="/konsul" class="link-light link-underline-opacity-0">Pilih Konsultasi</a></button>

    </div>
    <img src="{{ asset('img/doc.jpg') }}" alt="Healthcare Illustration" class="hero-image">
</section>

<section class="features">
    <div class="features-intro">
        <h2>Anxicare</h2>
        <p>Menyediakan layanan konsultasi online yang nyaman, terpercaya, dan sesuai dengan kebutuhan Anda.</p>
    </div>

    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">👍</div>
            <h3>Profesional dan Berpengalaman</h3>
            <p>Tim kami terdiri dari ahli di berbagai bidang yang siap memberikan panduan terpercaya.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">💬</div>
            <h3>Konsultasi Mudah dan Cepat</h3>
            <p>Hubungi kami kapan saja, dari mana saja, sesuai kenyamanan Anda.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🔒</div>
            <h3>Privasi Terjamin</h3>
            <p>Kami menjaga kerahasiaan dan kenyamanan Anda selama sesi konsultasi.</p>
        </div>
    </div>
</section>

@push('script')
    
@endpush
@endsection



