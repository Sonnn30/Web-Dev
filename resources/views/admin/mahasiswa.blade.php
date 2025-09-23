<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mahasiswa</title>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 border border-2">
                <img src="/bootstrap-original-wordmark-8x.png" alt="bootstrap" width="100px" height="100px">
            </div>
        </div>
                <div class="row">
             <div class="col-12 border border-2">
                 <nav class="navbar navbar-expand-lg bg-body-tertiary">
                 <div class="container-fluid">
                     <a class="navbar-brand" href="#">Navbar</a>
                     <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                     <span class="navbar-toggler-icon"></span>
                     </button>
                     <div class="collapse navbar-collapse" id="navbarNav">
                     <ul class="navbar-nav">
                         <li class="nav-item">
                         <a class="nav-link active" aria-current="page" href="{{ route('admin.mahasiswa')}}">Mahasiswa</a>
                         </li>
                         <li class="nav-item">
                         <a class="nav-link" href="{{ route('admin.dosen')}}">Dosen</a>
                         </li>
                         <li class="nav-item">
                         <a class="nav-link" href="#">Pricing</a>
                         </li>
                         <li class="nav-item">
                         <a class="nav-link disabled" aria-disabled="true">Disabled</a>
                         </li>
                     </ul>
                     </div>
                 </div>
                 </nav>
            </div>
        </div>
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

        <div class="row">
             <div class="col-12 text-center fixed-bottom border border-2">
                <h6>Copyright &copy</h6>
            </div>
        </div>
    </div>



</body>
</html>
