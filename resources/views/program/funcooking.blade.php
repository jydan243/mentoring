@extends('layouts.app')

@section('content')

<div class="container py-5">
    <h2 class="section-title text-center">Dokumentasi Kegiatan</h2>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div id="carouselDokumentasi" class="carousel slide shadow-lg rounded overflow-hidden" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselDokumentasi" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#carouselDokumentasi" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#carouselDokumentasi" data-bs-slide-to="2"></button>
                </div>
                
                <div id="carouselFunCooking" class="carousel slide shadow-lg rounded-4 overflow-hidden" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        @for ($i = 0; $i < 4; $i++)
                        <button type="button" data-bs-target="#carouselFunCooking" data-bs-slide-to="{{ $i }}" class="{{ $i == 0 ? 'active' : '' }}"></button>
                        @endfor
                </div>
                    
                <div class="carousel-inner">
                    @for ($i = 1; $i <= 4; $i++)
                    <div class="carousel-item {{ $i == 1 ? 'active' : '' }}" data-bs-interval="3000">
                        <img src="{{ asset('images/funcooking/foto' . $i . '.jpg') }}" class="d-block w-100" style="height: 500px; object-fit: cover;">
                        <div class="carousel-caption d-none d-md-block p-3 rounded-3" style="background: rgba(20, 83, 45, 0.7);">
                            <h5>Dokumentasi Ke-{{ $i }}</h5>
                            <p>Momen seru kegiatan Fun Cooking siswa-siswi SDIT Nurul Iman.</p>
                        </div>
                </div>
                @endfor
                </div>
                
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselFunCooking" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselFunCooking" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-success">Detail Dokumentasi</h4>
                    <p class="text-muted">
                        Dokumentasi ini mencakup seluruh rangkaian kegiatan mentoring di SDIT Nurul Iman. 
                        Tujuan dari kegiatan ini adalah untuk membentuk karakter siswa yang berakhlak mulia 
                        serta mempererat ukhuwah antar siswa dan mentor.
                    </p>
                    <hr>
                    <div class="d-flex justify-content-between text-muted small">
                        <span><i class="bi bi-calendar"></i> Update terakhir: Maret 2026</span>
                        <span><i class="bi bi-camera"></i> Fotografer: Tim Media SDIT</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection