<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Mahasiswa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
    <nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
        <div class="container">
            <a class="navbar-brand" href="#">Bina Nusantara University</a>
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menuUtama"
                aria-controls="menuUtama"
                aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        

            <div class="collapse navbar-collapse" id="menuUtama">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Beranda</a>
                    </li> 
                    <li class="nav-item">
                        <a class="nav-link" href="#">Mahasiswa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Mata Kuliah</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Tugas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Profil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>    

    <div class="container py-5">

        <h2 class="text-center mb-4">
            Portal Akademik
        </h2>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="card h-100 shadow-sm bg-light border-0 border-top border-5 border-primary">
                    <div class= "card-body">
                        <h5 class="card-title">
                            Data Mahasiswa
                        </h5>
                        <p class="card-text">
                            Daftar Mahasiswa
                        </p>
                        <img class="card-img-top w-50" src="assets/education.png" alt="gambar tdk ada">
                        <br>
                        <a href="#" class="btn btn-primary">lihat</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow-sm bg-light border-0 border-top border-5 border-success">
                    <div class= "card-body">
                        <h5 class="card-title">
                            Mata Kuliah
                        </h5>
                        <p class="card-text">
                            Daftar Mata Kuliah
                        </p>
                        <img class="card-img-top w-50" src="assets/text-books.png"  alt="gambar tidak ada" >
                        <br>
                        <a href="#" class="btn btn-success">lihat</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow-sm bg-light border-0 border-top border-5 border-warning">
                    <div class= "card-body">
                        <h5 class="card-title">
                            Tugas
                        </h5>
                        <p class="card-text">
                            Daftar Tugas
                        </p>
                        <img class="card-img-top w-50" src="assets/clipboard.png" alt="gambar tidak ada">
                        <br>
                        <a href="#" class="btn btn-warning">lihat</a>
                    </div>
                </div>
            </div>
        </div>
    </div>        
</body>
</html>