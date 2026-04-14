@extends('layouts.app')

@section('content')

<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            
            <div class="col-lg-6">
                <div id="carouselTujuan" class="carousel slide shadow-lg rounded-4 overflow-hidden" data-bs-ride="carousel">
                    
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#carouselTujuan" data-bs-slide-to="0" class="active"></button>
                        <button type="button" data-bs-target="#carouselTujuan" data-bs-slide-to="1"></button>
                    </div>

                    <div class="carousel-inner">
                        <div class="carousel-item active" data-bs-interval="4000">
                            <img src="{{ asset('images/bg1.jpeg') }}" class="d-block w-100" style="height: 400px; object-fit: cover;" alt="Kegiatan Mentoring 1">
                        </div>
                        
                        <div class="carousel-item" data-bs-interval="4000">
                            <img src="{{ asset('images/bg2.jpeg') }}" class="d-block w-100" style="height: 400px; object-fit: cover;" alt="Kegiatan Mentoring 2">
                        </div>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselTujuan" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselTujuan" data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>

            <div class="col-lg-6">
                <div></div>
                <div></div>
                <div class="ps-lg-4">
                    <h2 class="fw-bold mb-4 text-success">Tujuan Kegiatan Mentoring</h2>
                    
                    <ul class="list-group list-group-flush border-0">
                        <li class="list-group-item d-flex align-items-start border-0 px-0 py-3 bg-transparent">
                            <i class="bi bi-check-circle-fill text-success fs-5 me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Menumbuhkan adab yang baik siswa terhadap orang tua, guru, lingkungan, serta teman</h6>
                            </div>
                        </li>
                        <li class="list-group-item d-flex align-items-start border-0 px-0 py-3 bg-transparent">
                            <i class="bi bi-check-circle-fill text-success fs-5 me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Menumbuhkan adab yang baik dalam beribadah, dan khusyuk ketika di Masjid</h6>
                            </div>
                        </li>
                        <li class="list-group-item d-flex align-items-start border-0 px-0 py-3 bg-transparent">
                            <i class="bi bi-check-circle-fill text-success fs-5 me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Menumbuhkan sikap saling menghargai antar teman dan orang lain</h6>
                            </div>
                        </li>
                        <li class="list-group-item d-flex align-items-start border-0 px-0 py-3 bg-transparent">
                            <i class="bi bi-check-circle-fill text-success fs-5 me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Menjauhkan perilaku bulying di lingkungan sekolah</h6>
                            </div>
                        </li>
                        <li class="list-group-item d-flex align-items-start border-0 px-0 py-3 bg-transparent">
                            <i class="bi bi-check-circle-fill text-success fs-5 me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Menguatkan keimanan siswa kepada Allah</h6>
                            </div>
                        </li>
                        <li class="list-group-item d-flex align-items-start border-0 px-0 py-3 bg-transparent">
                            <i class="bi bi-check-circle-fill text-success fs-5 me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Menumbuhkan sikap berlomba-lomba dalam kebaikan</h6>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- PROGRAM -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h3 class="fw-bold text-success">Program Mentoring</h3>
            <div class="mx-auto" style="width: 60px; height: 3px; background: var(--ni-green-dark);"></div>
        </div>
                
        <div class="row g-4 text-center justify-content-center">
            <div class="col-md-4">
                <div class="card ni-card shadow-sm h-100">
                    <img src="{{ asset('images/pekanan/foto2.jpg') }}" class="ni-card-img">
                    <div class="card-body">
                        <h5 class="fw-bold">Mentoring Pekanan</h5>
                        <p class="text-muted small">Kegiatan mentoring pekanan rutin dilaksanakan setiap hari Jum'at</p>
                        <a href="{{ route('program.jumatan') }}" class="btn btn-ni btn-sm">Detail</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card ni-card shadow-sm h-100">
                    <img src="{{ asset('images/peskil/foto1.jpg') }}" class="ni-card-img">
                    <div class="card-body">
                        <h5 class="fw-semibold">Pesantren Kilat</h5>
                        <p class="text-muted small">Kegiatan ini dilaksanakan satu tahun sekali, dengan tujuan menumbuhkan kemandirian dan kedewasaan.</p>
                        <a href="{{ route('program.peskil') }}" class="btn btn-ni btn-sm">Detail</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card ni-card shadow-sm h-100">
                    <img src="{{ asset('images/funcooking/foto1.jpg') }}" class="ni-card-img">
                    <div class="card-body">
                        <h5 class="fw-bold">Fun Cooking</h5>
                        <p class="text-muted small">Kegiatan edukatif ini mengajak siswa-siswi memasak dengan hal yang menyenangkan dan kerja sama.</p>
                        <a href="{{ route('program.funcooking') }}" class="btn btn-ni btn-sm">Detail</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- KEGIATAN -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h3 class="fw-bold text-success">Kegiatan Terbaru</h3>
            <div class="mx-auto" style="width: 60px; height: 3px; background: var(--ni-green-dark);"></div>
        </div>

        <div class="row g-4 text-center justify-content-center">
            <div class="col-md-4">
                <div class="card ni-card shadow-sm h-100">
                    <img src="{{ asset('images/kegiatan/kegiatan1/foto3.jpg') }}" class="ni-card-img">
                    <div class="card-body">
                        <h5 class="fw-bold">Mentoring | Adab</h5>
                        <p class="text-muted small">Materi adab kepada guru</p>
                        <a href="{{ route('kegiatan.kegiatan1') }}" class="btn btn-ni btn-sm">Detail</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card ni-card shadow-sm h-100">
                    <img src="{{ asset('images/kegiatan/kegiatan2/foto1.jpg') }}" class="ni-card-img">
                    <div class="card-body">
                        <h5 class="fw-bold">Mentoring | Akhlaq</h5>
                        <p class="text-muted small">Materi aku sayang Ayah dan Bunda karena Allah</p>
                        <a href="{{ route('kegiatan.kegiatan2') }}" class="btn btn-ni btn-sm">Detail</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card ni-card shadow-sm h-100">
                    <img src="{{ asset('images/kegiatan/kegiatan3/foto1.jpg') }}" class="ni-card-img">
                    <div class="card-body">
                        <h5 class="fw-bold">Mentoring | Adab</h5>
                        <p class="text-muted small">Materi adab di masjid</p>
                        <a href="{{ route('kegiatan.kegiatan3') }}" class="btn btn-ni btn-sm">Detail</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card ni-card shadow-sm h-100">
                    <img src="{{ asset('images/kegiatan/kegiatan4/foto4.jpg') }}" class="ni-card-img">
                    <div class="card-body">
                        <h5 class="fw-bold">Mentoring | Adab</h5>
                        <p class="text-muted small">Materi adab kepada lingkungan</p>
                        <a href="{{ route('kegiatan.kegiatan4') }}" class="btn btn-ni btn-sm">Detail</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
