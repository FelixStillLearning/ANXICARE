@extends('templates.layout')
@section('content')
<div class="container">
    <h1>Pilih Psikolog</h1>
    
    <div class="carousel">
        <div class="carousel-container">
            @foreach ( $psikolog as $p)
            <div class="card">
                <img src="{{ asset('img/5-Kursus-Digital-Marketing-Online-untuk-Meningkatkan-Keterampilanmu-1-scaled-1.jpg') }}" alt="Dr. Edward Gani">
                <h2>Dr. Edward Gani, M. Psi.</h2>
                <p>Spesialisasi di Stress & Anxiety, Relationship, dan Gangguan Kepribadian</p>
                <button type="button"><a href="{{ url('/psikolog/' . $p->id)}}" class="link-light link-underline-opacity-0">Selengkapnya</></button>
            </div>
                
            @endforeach

        </div>

        <div class="carousel-nav">
            <button id="prev">&#8592;</button>
            <button id="next">&#8594;</button>
        </div>
    </div>
    
    <div class="dots">
        <span class="dot active"></span>
        <span class="dot"></span>
        <span class="dot"></span>
        <span class="dot"></span>
        <span class="dot"></span>
    </div>
</div>
    
@endsection