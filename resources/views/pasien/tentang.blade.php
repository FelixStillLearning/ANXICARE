@extends('templates.layout')
@section('container')

<div>
    <!-- Hero Section -->
    <section style="background-image: url('{{ asset('img/hero-background.jpg') }}'); background-size: cover; background-position: center; height: 60vh; position: relative;">
        <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(13, 148, 136, 0.4); display: flex; align-items: center; justify-content: center;">
            <h1 style="color: white; font-size: 2rem; font-weight: 600; text-align: center;">
                Karena Setiap Perasaan Berhak Didengar dan Dimengerti.
            </h1>
        </div>
    </section>

    <!-- About Us Section -->
    <section style="padding: 4rem 1.5rem; background-color: white;">
        <div style="text-align: center; margin-bottom: 3rem;">
            <h2 style="font-size: 2rem; font-weight: 600; color: #0d9488;">Tentang Kami</h2>
            <p style="color: #4b5563; margin-top: 1rem; max-width: 48rem; margin-left: auto; margin-right: auto;">
                Amicare adalah platform kesehatan mental yang hadir untuk mendampingi perjalananmu menuju jiwa yang lebih tenang dan bahagia.
            </p>
        </div>

        <!-- Features Section -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
            <!-- Feature 1 -->
            <div style="text-align: center;">
                <div style="margin-bottom: 1.5rem;">
                    <img src="{{ asset('img/icon-akses-mudah.png') }}" alt="Akses Mudah" style="width: 4rem; height: 4rem; margin: 0 auto; border-radius: 50%; background-color: #d1fae5; padding: 10px;">
                </div>
                <h3 style="font-size: 1.25rem; font-weight: 600; color: #0d9488;">Akses Mudah</h3>
                <p style="color: #4b5563; margin-top: 0.5rem;">
                    Layanan tersedia kapan saja dan di mana saja melalui berbagai perangkat.
                </p>
            </div>

            <!-- Feature 2 -->
            <div style="text-align: center;">
                <div style="margin-bottom: 1.5rem;">
                    <img src="{{ asset('img/icon-refleksi-diri.png') }}" alt="Refleksi Diri" style="width: 4rem; height: 4rem; margin: 0 auto; border-radius: 50%; background-color: #d1fae5; padding: 10px;">
                </div>
                <h3 style="font-size: 1.25rem; font-weight: 600; color: #0d9488;">Refleksi Diri</h3>
                <p style="color: #4b5563; margin-top: 0.5rem;">
                    Membantu mengeksplorasi diri untuk memahami kondisi mentalmu.
                </p>
            </div>

            <!-- Feature 3 -->
            <div style="text-align: center;">
                <div style="margin-bottom: 1.5rem;">
                    <img src="{{ asset('img/icon-ruang-aman.png') }}" alt="Ruang Aman" style="width: 4rem; height: 4rem; margin: 0 auto; border-radius: 50%; background-color: #d1fae5; padding: 10px;">
                </div>
                <h3 style="font-size: 1.25rem; font-weight: 600; color: #0d9488;">Ruang Aman</h3>
                <p style="color: #4b5563; margin-top: 0.5rem;">
                    Tempat untuk berbagi tanpa rasa takut dengan dukungan profesional.
                </p>
            </div>
        </div>
    </section>
</div>

@endsection
