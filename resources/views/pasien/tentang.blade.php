@extends('templates.layout')
@section('content')

<div class="landing-page">
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-overlay">
            <h1 class="hero-title">Karena Setiap Perasaan Berhak Didengar dan Dimengerti.</h1>
        </div>
    </section>

    <!-- About Us Section -->
    <section class="about">
        <div class="about-header">
            <h2>Tentang Kami</h2>
            <p>Anxicare adalah platform kesehatan mental yang hadir untuk mendampingi perjalananmu menuju jiwa yang lebih tenang dan bahagia.</p>
        </div>

        <!-- Features Section -->
        <div class="features">
            <div class="feature-line left"></div>
            <div class="feature-line right"></div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-hand-holding-medical"></i>
                </div>
                <h3>Akses Mudah</h3>
                <p>Mempermudah akses ke layanan kesehatan mental berkualitas bagi semua orang.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-book-reader"></i>
                </div>
                <h3>Refleksi Diri</h3>
                <p>Membantu pengguna mengenal dan memahami diri sendiri melalui fitur journaling.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Ruang Aman</h3>
                <p>Menyediakan tempat yang nyaman untuk berbagi dan mendapatkan dukungan profesional.</p>
            </div>
        </div>
    </section>
</div>

<style>
.landing-page {
    font-family: 'Poppins', sans-serif;
}

.feature-icon i {
    font-size: 2rem;
    color: #006757; /* Warna teal sesuai brand */
}

.hero {
    height: 80vh;
    background-image: linear-gradient(rgba(255, 255, 255, 0.813), rgba(255, 255, 255, 0.776)), 
                      url('{{ asset('img/alone.png') }}');
    background-size: cover;
    background-position: center;
    position: relative;
}

.hero-overlay {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
}

.hero-title {
    color: white;
    font-size: 2.5rem;
    font-weight: 600;
    text-align: center;
    max-width: 800px;
}

.about {
    padding: 5rem 2rem;
    background: white;
}

.about-header {
    text-align: center;
    max-width: 800px;
    margin: 0 auto 4rem auto;
}

.about-header h2 {
    color: #006757;
    font-size: 2.25rem;
    font-weight: 600;
    margin-bottom: 1.5rem;
}

.about-header p {
    color: #4B5563;
    font-size: 1.1rem;
    line-height: 1.6;
}

.features {
    display: flex;
    justify-content: space-around;
    max-width: 1200px;
    margin: 0 auto;
    position: relative;
    gap: 2rem;
}

.feature-line {
    position: absolute;
    height: 2px;
    background: #E5E7EB;
    width: 20%;
    top: 20%;
}

.feature-line.left {
    left: 25%;
}

.feature-line.right {
    right: 25%;
}

.feature-card {
    flex: 1;
    text-align: center;
    max-width: 300px;
}

.feature-icon {
    background: #E6F7F5;
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem auto;
}

.feature-icon img {
    width: 40px;
    height: 40px;
}

.feature-card h3 {
    color: #006757;
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 1rem;
}

.feature-card p {
    color: #4B5563;
    font-size: 0.95rem;
    line-height: 1.5;
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 2rem;
    }

    .features {
        flex-direction: column;
        align-items: center;
    }

    .feature-line {
        display: none;
    }

    .feature-card {
        margin-bottom: 2rem;
    }
}
</style>

@endsection