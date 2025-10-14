@extends('layout.master')
@section('konten')
@section('title', 'Menu Mahasiswa')
@section('menuMahasiswa', 'disabled')


<div class="row">
    <div class="col-8 border border-2">
            <h1>Halo ini adalah Page Mahasiswa</h1>
            <a href="{{ route('admin.dosen') }}">Ke Halaman Dosen</a>
            <a href="http://127.0.0.1:8000/admin/dosen"></a>
            <h2>Nilai: {{ $nilai }}</h2>
            @if ($nilai >65)
                <div class="alert alert-primary" role="alert">
                Selamat Anda Lulus!
                </div>
            @else
                <div class="alert alert-danger" role="alert">
                Anda tidak Lulus
                </div>
            @endif
            <ol>
                <?php
                    foreach ($mahasiswa as $index => $mhs){
                        echo "<li>$mhs</li>";
                    }
                ?>
                <li><?php echo $mahasiswa[0]."-".$jurusan[0]?></li>
                <li><?php echo $mahasiswa[1]."-".$jurusan[1] ?></li>
                <li><?php echo $mahasiswa[2]."-".$jurusan[2] ?></li>
                <li><?php echo $mahasiswa[3]; ?></li>
                <li><?php echo $mahasiswa[4]; ?></li>

                <h2>Jurusan</h2>
                <?php
                    foreach ($jurusan as $ndex => $jrs){
                        echo "<li>$jrs</li>";
                    }
                ?>
            </ol>
    </div>
    <div class="col-4 border border-2">
        <table class="table">
        <thead>
            <tr>
            <th scope="col">#</th>
            <th scope="col">First</th>
            <th scope="col">Last</th>
            <th scope="col">Handle</th>
            </tr>
        </thead>
        <tbody>
            <tr>
            <th scope="row">1</th>
            <td>Mark</td>
            <td>Otto</td>
            <td>@mdo</td>
            </tr>
            <tr>
            <th scope="row">2</th>
            <td>Jacob</td>
            <td>Thornton</td>
            <td>@fat</td>
            </tr>
            <tr>
            <th scope="row">3</th>
            <td>John</td>
            <td>Doe</td>
            <td>@social</td>
            </tr>
        </tbody>
        </table>
    </div>
</div>
@endsection

@section('list')
<ul>
    <li>Nasi liwet</li>
    <li>Nasi Uduk</li>
    <li>Nasi Kuning</li>
</ul>
@endsection
