@extends('layouts.app')

@section('content')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
</head>
<body>
<div class="container my-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Link Mutabaah Yaumiyah</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kelas</th>
                            <th>Link</th>
                            <th>Penanggung Jawab</th>
                            <th>Periode</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Kelas 1</td>
                            <td>
                                <a href="https://forms.gle/psSBdCcmdZV7hMLZ6" 
                                target="_blank" 
                                class="btn btn-sm btn-success">Isi Mutabaah</a>
                            </td>
                            <td>Bu Farheni Putri</td>
                            <td></td>
                        </tr>
                        
                        <tr>
                            <td>2</td>
                            <td>Kelas 2</td>
                            <td>
                                <a href="https://forms.gle/bWwYzWaj46ASjLQZ8" 
                                target="_blank" 
                                class="btn btn-sm btn-success">Isi Mutabaah</a>
                            </td>
                            <td>Bu Farheni Putri</td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>Kelas 3</td>
                            <td>
                                <a href="https://forms.gle/uA9wwP1eDF3s43y47" 
                                target="_blank" 
                                class="btn btn-sm btn-success">Isi Mutabaah</a>
                            </td>
                            <td>Pak Abdullah Sajidan</td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>4</td>
                            <td>Kelas 4</td>
                            <td>
                                <a href="https://forms.gle/8mfLH9Aa15gxUBQM7" 
                                target="_blank" 
                                class="btn btn-sm btn-success">Isi Mutabaah</a>
                            </td>
                            <td>Pak Abdullah Sajidan</td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>5</td>
                            <td>Kelas 5</td>
                            <td>
                                <a href="https://forms.gle/BED2ak5cAHKhexxd7" 
                                target="_blank" 
                                class="btn btn-sm btn-success">Isi Mutabaah</a>
                            </td>
                            <td>Pak Muhammad Sholeh</td>
                            <td></td>
                        </tr>

                        <tr>
                            <td>6</td>
                            <td>Kelas 6</td>
                            <td>
                                <a href="https://forms.gle/LGgH1CtrrxHtK4v49" 
                                target="_blank" 
                                class="btn btn-sm btn-success">Isi Mutabaah</a>
                            </td>
                            <td>Pak Muhammad Sholeh</td>
                            <td></td>
                        </tr>
                    </tbody>

                </table>
            </div>

        </div>

        <div>
            <ul>
                <li>Sholat 5 waktu (Shubuh, Dzuhur, Ashar, Maghrib dan Isya)</li>
                <li>Sholat tahajjud/qiyamullail min 1x dalam sepekan</li>
                <li>Sholat rawatib min 1x dalam sepekan</li>
                <li>Sholat dhuha dalam sepekan</li>
                <li>Mengaji dan Murojaah | ya atau tidak</li>
                <li>Membantu Orang Tua dalam sepekan</li>
                <li>Infaq/Shodaqoh/Berbagi dalam sepekan</li>
            </ul>
        </div>
    </div>
</div>
</body>
</html>

@endsection