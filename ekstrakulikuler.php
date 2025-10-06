<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'beranda';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>company profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<body>  
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-lg-fixed-top sticky-top">
   <div class="container">
    <img src="image/logo.png" alt="gambar" width="40" height="40">
    <a class="navbar-brand" href="index.php?page=beranda">SMK Negeri 4</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse text-right" id="navbarText">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        
        <li class="nav-item">
          <a class="nav-link <?=($page=='beranda')?'active':''?>" href="index.php">Beranda</a>
        </li>

        <!-- PROFIL -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?= in_array($page,['identitas','sejarah','visi-misi','kepalasekolah'])?'active':''?>" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Profil
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="identitas.php">Identitas Sekolah</a></li>
            <li><a class="dropdown-item" href="sejarah.php">Sejarah</a></li>
            <li><a class="dropdown-item" href="visi-misi.php">Visi & Misi</a></li>
            <li><a class="dropdown-item" href="kepalasekolah.php">Kepala sekolah</a></li>
          </ul>
        </li>

        <!-- KURIKULUM -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?=($page=='konsentrasi-keahlian')?'active':''?>" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Kurikulum
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="konsentrasikeahlian.php">Konsentrasi Keahlian</a></li>
          </ul>
        </li>

        <!-- KESISWAAN -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?= in_array($page,['organisasi','ekstrakulikuler'])?'active':''?>" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Kesiswaan
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="organisasi.php">Organisasi</a></li>
            <li><a class="dropdown-item" href="ekstrakulikuler.php">Ekstrakurikuler</a></li>
          </ul>
        </li>

        <li class="nav-item"><a class="nav-link <?=($page=='galeri')?'active':''?>" href="index.php?page=galeri">Galeri</a></li>
        <li class="nav-item"><a class="nav-link <?=($page=='berita')?'active':''?>" href="index.php?page=berita">Berita</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Ekstrakurikuler -->
<section class="ekskul-section py-5">
  <div class="container text-center text-white">
    <h2 class="ekskul-title fw-bold mb-4">Ekstrakurikuler</h2>

    <div class="row justify-content-center g-4">
      <?php
      // Data ekskul
      $ekskul = [
        ["nama" => "Paskibra", "img" => "img/paskibra.png"],
        ["nama" => "Pramuka", "img" => "img/pramukaa.png"],  
        ["nama" => "PMR", "img" => "img/pmr.png"],
        ["nama" => "PKS", "img" => "img/pks.jpg"],
        ["nama" => "PLH", "img" => "img/plh.png"],
        ["nama" => "Perisai Diri", "img" => "img/pd.jpg"],
        ["nama" => "ITCLUB", "img" => "img/it.png"],
        ["nama" => "EnglishClub", "img" => "img/englishclub.jpg"],
        ["nama" => "Cinematography", "img" => "img/cinematography.jpg"],
        ["nama" => "Futsal", "img" => "img/futsal.jpg"],
        ["nama" => "Basket", "img" => "img/basket.jpg"],
        ["nama" => "Voly", "img" => "img/voli.jpeg"],
        ["nama" => "SepakBola", "img" => "img/sepakbola.jpg"],
        ["nama" => "Seni", "img" => "img/osis.jpg"],
      ];

      // Loop tampilkan
      foreach ($ekskul as $e): ?>
        <div class="col-6 col-md-4 col-lg-2">
          <div class="card h-100 text-center shadow-sm border-0">
            <div class="card-body">
              <img src="<?= $e['img'] ?>" class="img-fluid mb-2" alt="<?= $e['nama'] ?>" style="max-height:120px;">
              <h6 class="fw-bold text-dark"><?= $e['nama'] ?></h6>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section

    <footer class="bg-light text-dark pt-5 pb-3 mt-5">
  <div class="container">
    <div class="row g-4">
      
      <!-- Kolom Alamat -->
      <div class="col-md-4">
        <h5 class="mb-3">Alamat</h5>
        <p>SMK Negeri 4 Tasikmalaya<br>
          Jl. Depok, Sukamenak, Purbaratu,<br>
          Kota Tasikmalaya, Jawa Barat 46196
        </p>
        <div class="rounded shadow-sm" style="height:200px; overflow:hidden;">
       <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.21316363173!2d108.25189907473127!3d-7.329939972089316!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f59eeb6bda36f%3A0xa9e724a275da6c2d!2sSMK%20Negeri%204%20Tasikmalaya!5e0!3m2!1sid!2sid!4v1758073289629!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>

      <!-- Kolom Kontak -->
      <div class="col-md-4">
        <h5 class="mb-3">Kontak</h5>
        <p><i class="bi bi-telephone-fill text-primary"></i> 0265-312059</p>
        <p><i class="bi bi-envelope-fill text-primary"></i> info@smkn4-tsm.sch.id</p>
        
        <h6 class="mt-4 mb-2">Media Sosial</h6>
        <div class="d-flex gap-3 fs-4">
          <a href="https://www.facebook.com/4smkn" class="text-dark"><i class="bi bi-facebook"></i></a>
          <a href="https://www.instagram.com/smkn4tsmofficial/" class="text-dark"><i class="bi bi-instagram"></i></a>
          <a href="https://www.tiktok.com/@smkn4tasikmalaya?_t=ZS-8zNqoHjBgps&_r=1" class="text-dark"><i class="bi bi-tiktok"></i></a>
          <a href="https://youtube.com/@smkn4tasikmalayamediaoffic704?si=8V2m0TL4O7j7kLMD" class="text-dark"><i class="bi bi-youtube"></i></a>
        </div>
      </div>

      <!-- Kolom Link Lainnya -->
      <div class="col-md-4">
        <h5 class="mb-3">Link Lainnya</h5>
        <ul class="list-unstyled">
          <li><a href="https://kemendikdasmen.go.id/" class="text-decoration-none text-dark">Kemdikbud</a></li>
          <li><a href="#" class="text-decoration-none text-dark">Dapodiknasmen</a></li>
          <li><a href="#" class="text-decoration-none text-dark">PSMK</a></li>
          <li><a href="#" class="text-decoration-none text-dark">Disdik Jabar</a></li>
        </ul>
      </div>

    </div>

    <hr class="mt-4">
    <p class="text-center mb-0">&copy; 2025. SMK Negeri 4 Tasikmalaya. Nida Khoiriyah</p>
  </div>
</footer>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>


    </div>

</body>
</html>