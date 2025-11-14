<?php
include 'config.php';
?>

<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link rel="stylesheet" href="css/style.css">

  <title>Kotak Saran</title>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-dark bg-danger shadow-sm fixed-top">
    <div class="container">
      <a class="navbar-brand" href="#">
        <img src="img/logo.png" width="50" height="50" class="d-inline-block align-top " alt="">
        ITB Ahmad Dahlan Jakarta
      </a>
    </div>

  </nav>
  <!--Akhir Navbar  -->

  <!-- Jumbotron -->
  <section class="jumbotron text-center text-white">
    <h1 class="display-4 fw-bold">Selamat Datang Di Kotak Saran Digital</h1>
    <p class="lead">Bersama Membangun masyarakat socio-technopreneur</p>
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
      <path fill="#ffffff" fill-opacity="1" d="M0,128L60,144C120,160,240,192,360,181.3C480,171,600,117,720,106.7C840,96,960,128,1080,149.3C1200,171,1320,181,1380,186.7L1440,192L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z"></path>
    </svg>
  </section>

  <!-- Akhir Jumbotron -->

  <!-- Kotak Saran -->

  <section id="kotak">
    <div class="container">
      <div class="row text-center mb-5">
        <div class="col">
          <h2>Kotak Saran</h2>
        </div>
      </div>
      <div class="row justify-content-center">
        <div class="col-md-6">
          <div class="alert alert-success alert-dismissible fade show d-none my-alert" role="alert">
            <strong>Terima Kasih!</strong> Kritik dan Saran anda sudah kami terima.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          <form action="submit.php" method="POST" id="form">
            <div class="mb-3">
              <label for="pesan" class="form-label">Leave a reply...</label>
              <textarea class="form-control" id="pesan" rows="3" name="pesan" required></textarea>
            </div>
            <select class="form-control mb-3" name="penerima" id="penerima" required>
              <option value="">-- Pilih Tujuan --</option>
              <option value="allanalfarizi22@gmail.com">Warek I</option>
              <option value="hendriktarigan52@gmail.com">Dekan FTD</option>
              <option>Dekan FEB</option>
              <option>Kaprodi SI</option>
              <option>Kaprodi TI</option>
              <option>Kaprodi DKV</option>
              <option>Kaprodi Arsitektur</option>
              <option>Kaprodi Manajemen</option>
              <option>Kaprodi Akutansi</option>
              <option>Kaprodi D3 Keuangan</option>
              <option>Kaprodi D3 Akutansi</option>
              <option>Pascasarjana</option>
              <option>BPM</option>
              <option>LP3M</option>
              <option>KUI</option>
              <option>Perpustakaan</option>
              <option>Bag.Akademik</option>
              <!-- Other options -->
            </select>
            <div class="mb-3">
              <label for="nama" class="form-label">Nama</label>
              <input type="text" class="form-control" id="nama" name="nama" required />
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" id="email" name="email" required />
            </div>
            <hr>
            <button type="submit" class="btn btn-danger btn-kirim">Kirim</button>
            <button class="btn btn-danger btn-loading d-none" type="button" disabled>
              <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
              Loading...
            </button>
          </form>
        </div>
      </div>
    </div>
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
      <path fill="#dc3545" fill-opacity="1" d="M0,224L60,234.7C120,245,240,267,360,245.3C480,224,600,160,720,138.7C840,117,960,139,1080,160C1200,181,1320,203,1380,213.3L1440,224L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z"></path>
    </svg>
  </section>


  <!-- Akhir KS -->

  <!-- Footer -->
  <footer class="bg-danger text-white pb-3">
    <div class="container text-center">
      <div class="row">
        <div class="col-sm-12">
          <p>&copy;Copyright 2024 | built by. <a href="http://instagram.com/itb_ahmaddahlan" class="text-white fw-bold">ITB Ahmad Dahlan Jakarta</a></p>
        </div>
      </div>
    </div>
    </div>
  </footer>
  <!-- Akhir Footer -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>




</body>

</html>