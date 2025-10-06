<?php

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>company profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous" />
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  </head>

  <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-lg-fixed-top sticky-top">
      <div class="container">
        <img src="image/logo.png" alt="gambar" width="40" height="40" />
        <a class="navbar-brand" href="#">SMK Negeri 4</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse text-right" id="navbarText">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link" href="index.php">Beranda</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="profile.php" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false"> Profil </a>
              <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="identitas.php">Identitas Sekolah</a></li>
                <li><a class="dropdown-item" href="sejarah.php">Sejarah</a></li>
                <li><a class="dropdown-item" href="visi-misi.php">Visi & Misi</a></li>
                <li><a class="dropdown-item" href="kepalasekolah.php">Kepala sekolah</a></li>
              </ul>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false"> kurikulum </a>
              <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="konsentrasi-keahlian.php">Konsentrasi Keahlian</a></li>
                <li><a class="dropdown-item" href="sejarah.php">Sejarah</a></li>
              </ul>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false"> kesiswaan </a>
              <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="organisasi.php">Organisasi</a></li>
                <li><a class="dropdown-item" href="ekstrakulikuler.php">Ekstrakurikuler</a></li>
              </ul>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="galeri.php">Galeri</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="berita.php">Berita</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Berita / Program -->
    <section class="program-box mt-5 pt-5">
      <div class="container">
        <div class="program-card">
          <div class="row gx-5">
            <!-- Kolom kiri -->
            <div class="col-md-6 border-end">
              <h5><p>Latar Belakang</p></h5>

              <p>
                Sejalan dengan Program Pemerintah dibidang pendidikan Menengah Kejuruan pada saat itu yakni pemerataan akses ditambah pula dengan banyaknya keinginan masyarakat yang mengharapkan, adanya SMK Negeri di daerah Kecamatan
                Purbaratu Kota Tasikmalaya, terutama untuk menampung tamatan dari SLTP yang ingin melanjutkan ke SMK maka beberapa tokoh masyarakat, unsur pejabat pemerintah di Kecamatan Purbaratu Kota Tasikmalaya mengusulkan kepada
                pemerintah Kota Tasikmalaya dan Pemerintah Provinsi Jawa Barat, agar berdirinya SMK Negeri di Kecamatan Purbaratu Kota Tasikmalaya.
              </p>
            </div>

            <!-- Kolom kanan -->
            <div class="col-md-6">
              <h5><p>Mulai Berdiri</p></h5>

              <p>
                Setelah melalui perjuangan yang sangat panjang dari berbagai pihak khususnya Disdik Kota Tasikmalaya dan pihak-pihak terkait lainnya sesuai prosedur dan ketentuan yang berlaku pada waktu itu dengan mengucapkan syukur
                Alhamdulillah akhirnya pada tahun pelajaran 2010/2011 SMK Negeri 4 Tasikmalaya mulai berdiri, pada awalnya membuka Kompetensi Keahlian Teknik Komputer dan Jaringan dengan pendaftar peserta Didik Baru pada waktu itu berjumlah
                44 orang. Pada awalnya tempat belajar menumpang di SMP Negeri 17 Kota Tasikmalaya, dan sekolah induknya adalah SMK Negeri 2 Kota Tasikmalaya, Untuk Tenaga pendidik dan Tenaga Kependidikan masih dibantu sepenuhnya oleh kedua
                sekolah tersebut. Pada tahun 2012 keluarlah surat Izin Pendirian berdasarkan keputusan kepala Badan Pelayanan Perizinan Terpadu Kota Tasikmalaya No. 420/9/SK-BPPT/2012 Tanggal 06 Februari 2012.
              </p>
            </div>
          </div>
        </div>
      </div>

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