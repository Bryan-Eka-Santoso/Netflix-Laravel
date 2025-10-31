<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netflix - ID</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="<?php echo e(url('css/style.css')); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="#">
      <img src="asset_tugas/logo.png" alt="Netflix" height="50">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 float-end text-end">
        <li class="nav-item mx-1 my-1">
          <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
            <input type="radio" class="btn-check" name="btnradio" id="btnradio1" autocomplete="off">
            <a href="<?php echo e(url('/english')); ?>" class="btn btn-outline-light" for="btnradio1">English</a>

            <input type="radio" class="btn-check" name="btnradio" id="btnradio2" autocomplete="off" checked>
            <a href="<?php echo e(url('/indoensia')); ?>" class="btn btn-outline-light" for="btnradio2">Bahasa Indonesia</a>
          </div>
        </li>
        <li class="nav-item mx-1 my-1">
          <button class="btn btn-danger fw-bold">Masuk</button>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Jumbotron -->
<section class="text-white text-center d-flex align-items-center justify-content-center" id="jumbotron">
  <div>
    <h1 class="fw-bold judul-jumbotron">Film, acara TV tak terbatas, dan banyak lagi</h1>
    <h6 class="mt-3">Harga mulai dari Rp54.000. Batalkan kapan pun.</h6>
    <p class="mt-5">Siap menonton? Masukkan email untuk membuat atau memulai lagi keanggotaanmu.</p>
    <div class="d-flex align-items-center justify-content-center gap-2">
      <input type="email" class="form-email bg-transparent" placeholder="Alamat email">
      <a href="film.php" class="btn btn-danger">Mulai <i class="bi bi-chevron-right"></i></a>
    </div>
  </div>
</section>
<!-- Jumbotron End -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html><?php /**PATH C:\laragon\www\TugasM5\TugasM5\resources\views/home-id.blade.php ENDPATH**/ ?>