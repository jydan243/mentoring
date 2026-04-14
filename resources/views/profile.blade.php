@extends('layouts.app')

@section('content')

<!-- SECTION PROFIL -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">

            <!-- Logo -->
            <div class="col-md-4 text-center mb-4">
                <img src="{{ asset('images/logomentoring.png') }}" 
                     alt="Logo SDIT Nurul Iman" 
                     class="img-fluid rounded shadow"
                     style="max-width: 250px;">
            </div>

            <!-- Narasi -->
            <div class="col-md-8">
                <h2 class="fw-bold mb-3">Profil Mentoring SDIT Nurul Iman</h2>
                <p class="text-muted">
                    Mentoring SDIT Nurul Iman atau Bina Pribadi Islami merupakan Membentuk karakter siswa SDIT Nurul Iman menjadi pribadi yang bertakwa, beradab dan berakhlakul karimah. 
                    Program ini bertujuan memberikan bimbingan, pendampingan, dan penguatan nilai-nilai Islam secara terstruktur dan menyenangkan
                </p>
                <p class="text-muted">
                    Kegiatan mentoring meliputi Mentoring Pekanan, 
                    Pesantren Kilat, Fun Cooking, serta Evaluasi Mutabaah Harian. 
                    Dengan pendampingan guru pembimbing, diharapkan siswa tumbuh 
                    menjadi generasi Qurani yang unggul.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- SECTION ANGGOTA -->
<div class="container py-5">

    <h2 class="text-center mb-5">Struktur Tim Mentoring</h2>

    <!-- Pembina -->
    <div class="row justify-content-center text-center mb-4">

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card shadow-sm border-0">
                <img src="{{ asset('images/hamdan.png') }}" class="card-img-top" style="height:250px; object-fit:cover;">
                <div class="card-body">
                    <h6 class="fw-bold">Pembina 1</h6>
                    <p class="text-muted mb-0">Hamdan, M.Pd.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card shadow-sm border-0">
                <img src="{{ asset('images/toriq1.png') }}" class="card-img-top" style="height:250px; object-fit:cover;">
                <div class="card-body">
                    <h6 class="fw-bold">Pembina 2</h6>
                    <p class="text-muted mb-0">Torikul Hadi, S.Pd.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card shadow-sm border-0">
                <img src="{{ asset('images/ragil.jpg') }}" class="card-img-top" style="height:250px; object-fit:cover;">
                <div class="card-body">
                    <h6 class="fw-bold">Pembina 3</h6>
                    <p class="text-muted mb-0">Ragil Adi Sulistyorini, S.Pd.</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Pengurus Inti -->
    <div class="row justify-content-center text-center mb-4">

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card shadow-sm border-0">
                <img src="{{ asset('images/zul1.png') }}" class="card-img-top" style="height:250px; object-fit:cover;">
                <div class="card-body">
                    <h6 class="fw-bold">Ketua</h6>
                    <p class="text-muted mb-0">Zulfikar Auliya Ahmad, S.Pd.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card shadow-sm border-0">
                <img src="{{ asset('images/puput.jpg') }}" class="card-img-top" style="height:250px; object-fit:cover;">
                <div class="card-body">
                    <h6 class="fw-bold">Sekretaris</h6>
                    <p class="text-muted mb-0">Farheni Putri, S.Pd.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card shadow-sm border-0">
                <img src="{{ asset('images/retno.jpg') }}" class="card-img-top" style="height:250px; object-fit:cover;">
                <div class="card-body">
                    <h6 class="fw-bold">Bendahara</h6>
                    <p class="text-muted mb-0">Retno Astrianingsih, S.Si.</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Divisi -->
    <div class="row justify-content-center text-center">

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card shadow-sm border-0">
                <img src="{{ asset('images/umay.jpg') }}" class="card-img-top" style="height:250px; object-fit:cover;">
                <div class="card-body">
                    <h6 class="fw-bold">Media</h6>
                    <p class="text-muted mb-0">Humairoh Putri Syarifah, S.Ag.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card shadow-sm border-0">
                <img src="{{ asset('images/umi.jpg') }}" class="card-img-top" style="height:250px; object-fit:cover;">
                <div class="card-body">
                    <h6 class="fw-bold">Kurikulum Materi 1</h6>
                    <p class="text-muted mb-0">Umi Sudiyah, S.Pd.I.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card shadow-sm border-0">
                <img src="{{ asset('images/neneng.jpg') }}" class="card-img-top" style="height:250px; object-fit:cover;">
                <div class="card-body">
                    <h6 class="fw-bold">Kurikulum Materi 2</h6>
                    <p class="text-muted mb-0">Neneng Hasanah, S.Pd.</p>
                </div>
            </div>
        </div>
        
        <!-- Mutabaah -->
        <div class="row justify-content-center text-center">
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card shadow-sm border-0">
                <img src="{{ asset('images/sholeh1.png') }}" class="card-img-top" style="height:250px; object-fit:cover;">
                <div class="card-body">
                    <h6 class="fw-bold">Mutabaah 1</h6>
                    <p class="text-muted mb-0">Muhammad Sholeh, S.Pd.</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card shadow-sm border-0">
                <img src="{{ asset('images/jidan1.png') }}" class="card-img-top" style="height:250px; object-fit:cover;">
                <div class="card-body">
                    <h6 class="fw-bold">Mutabaah 2</h6>
                    <p class="text-muted mb-0">Abdullah Sajidan</p>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>

@endsection