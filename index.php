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

        <li class="nav-item"><a class="nav-link <?=($page=='galeri')?'active':''?>" href="galeri.php">Galeri</a></li>
        <li class="nav-item"><a class="nav-link <?=($page=='berita')?'active':''?>" href="berita.php">Berita</a></li>
      </ul>
    </div>
  </div>
</nav>


<!-- KONTEN UTAMA -->
<?php
if($page == 'beranda'){
?>
  <!-- Foto sebelum sambutan -->
  <div class="foto-separator text-center">
    <img src="image/smkn4tsm.jpeg" alt="SMKN 4 Tasikmalaya" class="img-fluid rounded shadow">
  </div>

  <!-- Sambutan -->
  <div class="container sambutan">
    <div class="foto text-center">
      <p class="judul">Sambutan <br><span>Kepala Sekolah</span></p>
      <img src="image/kepalasekolah..png" alt="Kepala Sekolah">
    </div>
    <div class="teks">
      <h3>Kurniawan S.Pd, M.Pd</h3>
      <p><i>Assalamualaikum Warahmatullahi Wabarakatuh</i></p>
      <p>
      Segala puji dan syukur kita panjatkan kehadirat Allah SWT, semoga kita semua ada dalam lindungan-Nya. 
      Dan atas perkenan-Nya pula kami dapat menghadirkan website SMK Negeri 4 Tasikmalaya ini. 
      Kami berharap dengan adanya website ini para pengunjung dapat mengenal lebih jauh tentang sekolah kami 
      sehingga dapat mempererat tali silaturrahmi antara sekolah dengan masyarakat demi kemajuan kita bersama.
    </p>
    <p>
      Tiada gading yang tak retak, website kami ini masih dalam proses pengembangan, 
      masih banyak kekurangan yang harus kami perbaiki. Kritik dan saran yang membangun sangat kami harapkan 
      untuk pengembangan ke depan.
    </p>
    <p>
      Akhirnya, saya mengucapkan terimakasih yang sebesar-besarnya kepada semua pihak yang telah membantu. 
      Wassalamu'alaikum Warahmatullahi Wabarakatuh.
    </p>
    </div>
  </div>

  <section>
  <div class="container py-4">
    <h3 class="text-center mb-4 fw-bold text-primary">
      <a href="konsentrasi-keahlian.html" class="text-decoration-none text-primary">
        Konsentrasi Keahlian
      </a>
    </h3>
  </div>


<div class="row pt-4 g-4">   <!-- tambahin g-4 -->

  <div class="container py-4">
  <div class="row text-center">
    <div class="col-md-4 mb-4">
      <div class="card p-3 shadow-sm">
        <img src="image/pplg.png" alt="PPLG" class="mx-auto" width="80">
        <h5 class="mt-3">PPLG</h5>
        <p>Pengembangan Perangkat Lunak & Gim</p>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card p-3 shadow-sm">
        <img src="image/tjkt.png" alt="TJKT" class="mx-auto" width="80">
        <h5 class="mt-3">TJKT</h5>
        <p>Teknik Jaringan Komputer & Telekomunikasi</p>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card p-3 shadow-sm">
        <img src="image/dkv.png" alt="DKV" class="mx-auto" width="80">
        <h5 class="mt-3">DKV</h5>
        <p>Desain Komunikasi Visual</p>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card p-3 shadow-sm">
        <img src="image/tbsm.png" alt="TBSM" class="mx-auto" width="80">
        <h5 class="mt-3">TBSM</h5>
        <p>Teknik & Bisnis Sepeda Motor</p>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card p-3 shadow-sm">
        <img src="image/toi.png" alt="TOI" class="mx-auto" width="80">
        <h5 class="mt-3">TOI</h5>
        <p>Teknik Otomasi Industri</p>
      </div>

    </div>
    <div class="col-md-4 mb-4">
      <div class="card p-3 shadow-sm">
        <img src="image/surabi.jpeg" alt="TOI" class="mx-auto" width="80">
        <h5 class="mt-3">Tata Boga</h5>
        <p>enak</p>
      </div>
  </div>
</div>
</section>

  <!-- Berita -->
  <section id="berita">
  <div class="container">
    <div class="text-center mb-5">
      <h2>Berita Sekolah</h2>
      <p class="text-muted">Informasi terbaru kegiatan SMK Negeri 4</p>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card berita-card h-100 shadow-sm">
          <img src="image/berita.png" class="card-img-top" alt="Berita">
          <div class="card-body">
           
            <h5><p class="card-text">SMKN 4 Tasikmalaya Koneksikan Iduka dengan Pencari Kerja</p></h5>
            <p class="text-muted small">Kamis, 12 Oktober 2023</p>
            <a href="https://radartasik.id/2023/10/12/smkn-4-tasikmalaya-koneksikan-iduka-dengan-pencari-kerja/" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card berita-card h-100 shadow-sm">
          <img src="image/kerjasama.png" class="card-img-top" alt="Berita 2">
          <div class="card-body">
          
           
            <h5><p class="card-text">Sinergi Bagi Negeri, DAM Kerjasama dengan SMKN 4 Tasikmalaya Terapkan KTBSM Sepeda Motor Astra Honda</p></h5>
            <p class="text-muted small">Kamis, 2 Maret 2023</p>
            <a href="https://jabar.tribunnews.com/2023/03/02/sinergi-bagi-negeri-dam-kerjasama-dengan-smkn-4-tasikmalaya-terapkan-ktbsm-sepeda-motor-astra-honda" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card berita-card h-100 shadow-sm">
          <img src="image/safetyriding.png" class="card-img-top" alt="Berita 3">
          <div class="card-body">
           
            <p class="text-muted small">20 Mei 2024</p>
            <h5><p class="card-text">Honda Resmikan Safety Riding Lab di SMKN 4 Tasikmalaya, Ciptakan Bibit Keselamatan di Jawa Barat</p></h5>
            <a href="https://www.pikiran-rakyat.com/otomotif/pr-018109177/honda-resmikan-safety-riding-lab-di-smkn-4-tasikmalaya-ciptakan-bibit-keselamatan-pada-gen-z?page=all" class="btn btn-primary btn-sm">Baca Selengkapnya</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
} elseif($page == 'identitas'){
  echo "<div class='container py-5'><h1>Identitas Sekolah</h1><p>Isi identitas sekolah di sini...</p></div>";
} elseif($page == 'sejarah'){
  echo "<div class='container py-5'><h1>Sejarah Sekolah</h1><p>Isi sejarah sekolah di sini...</p></div>";
} elseif($page == 'visi-misi'){
  echo "<div class='container py-5'><h1>Visi & Misi</h1><p>Isi visi misi sekolah di sini...</p></div>";
} elseif($page == 'kepalasekolah'){
  echo "<div class='container py-5'><h1>Kepala Sekolah</h1><p>Profil kepala sekolah di sini...</p></div>";
} elseif($page == 'konsentrasi-keahlian'){
  echo "<div class='container py-5'><h1>Konsentrasi Keahlian</h1><p>Isi jurusan/keahlian di sini...</p></div>";
} elseif($page == 'organisasi'){
  echo "<div class='container py-5'><h1>Organisasi</h1><p>Isi organisasi siswa di sini...</p></div>";
} elseif($page == 'ekstrakulikuler'){
  echo "<div class='container py-5'><h1>Ekstrakurikuler</h1><p>Isi ekskul di sini...</p></div>";
} elseif($page == 'galeri'){
  echo "<div class='container py-5'><h1>Galeri</h1><p>Kumpulan foto sekolah...</p></div>";
} elseif($page == 'berita'){
  echo "<div class='container py-5'><h1>Berita</h1><p>Kumpulan berita sekolah...</p></div>";
}
?>


<!-- FOOTER -->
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
          </iframe>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>