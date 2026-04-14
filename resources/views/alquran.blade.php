@extends('layouts.app')

@section('content')

<section class="py-5 bg-light text-center">
    <div class="container">
        <h2 class="fw-bold">Buku Do'a dan Dzikir</h2>
        <p class="text-muted, fw-bold">
            Kumpulan Do'a dan Dzikir yang harus jadi pembiasaan sholih-sholihah SDIT Nurul Iman
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">

            <div class="col-md-4">
                <div class="card ni-card shadow-sm h-100 text-center">
                    <img src="{{ asset('images/buku.png') }}" class="ni-card-img">
                    <div class="card-body">
                        <h5 class="fw-bold">Tidak Untuk UMUM</h5>
                        <a href="https://drive.google.com/file/d/15SL6FyRvaCGPK7JpO7akX_BZxtnYP1kl/view?usp=sharing"
                        target="_blank"
                        class="btn btn-ni btn-sm">📖 Klik untuk buka</a>
                    </div>
                </div>
            </div>
    </div>
</section>

@endsection