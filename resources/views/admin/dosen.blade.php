<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dosen</title>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('style.css') }}">

</head>
<body>
    <h1>Halo ini adalah page Dosen</h1>
    <a href="{{ route('admin.mahasiswa', $n=90) }}">Ke Halaman mahasiswa</a>

    <ol>
        <li>{{ $dosen[0] }} - {{ $jurusan[0]}} - {{ $nilai[0]}}</li>
        <li>{{ $dosen[1] }} - {{ $jurusan[1]}} - {{ $nilai[1]}}</li>
        <li>{{ $dosen[2] }} - {{ $jurusan[2]}} - {{ $nilai[2]}}</li>
    </ol>

    @foreach ($dosen as $index => $mhs )
        <li>{{ $mhs }} - {{ $jurusan[$index] }} - {{ $nilai[$index] }} </li>
    @endforeach


    @for($i = 0; $i < 10; $i++)
        {{ $i }}
    @endfor
</body>
</html>
