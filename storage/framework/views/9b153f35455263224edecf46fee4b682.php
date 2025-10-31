<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netflix - Movies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="<?php echo e(url('css/style.css')); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body class="bg-film">
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="#">
      <img src="<?php echo e(url('asset_tugas/logo.png')); ?>" alt="" height="50">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 float-end d-flex align-items-center gap-2">
        <li class="nav-item mx-1">
          <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
            <input type="radio" class="btn-check" name="btnradio" id="btnradio1" autocomplete="off">
            <a href="<?php echo e(url('/films')); ?>" class="btn btn-outline-light" for="btnradio1">All</a>


            <input type="radio" class="btn-check" name="btnradio" id="btnradio2" autocomplete="off" checked>
            <a href="<?php echo e(url('/films/series')); ?>" class="btn btn-outline-light" for="btnradio2">Series</a>

            <input type="radio" class="btn-check" name="btnradio" id="btnradio3" autocomplete="off">
            <a href="<?php echo e(url('/films/movies')); ?>" class="btn btn-outline-light" for="btnradio3">Movies</a>
          </div>
        </li>
        <li class="nav-item mx-1 my-1">
          <a href="<?php echo e(url('/reviews')); ?>" class="btn btn-danger fw-bold">Reviews</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<!-- Film -->
 <div class="container-fluid py-3">
    <div class="row">
        <div class="d-flex mt-3 text-white gap-2 align-items-center mb-2">
          <i class="bi bi-funnel-fill"></i> <span class="fw-bold">Filter by Genre : </span>
          <a href="<?php echo e(url('/films/series')); ?>" class="btn btn-sm <?php echo e(request()->routeIs('films.series') && !request()->route('genre') ? 'btn-danger' : 'btn-outline-light'); ?>">All Genres</a>
          <a href="<?php echo e(url('/films/series/aksi')); ?>" class="btn btn-sm <?php echo e(request()->route('genre') == 'aksi' ? 'btn-danger' : 'btn-outline-light'); ?>">Aksi</a>
          <a href="<?php echo e(url('/films/series/animasi')); ?>" class="btn btn-sm <?php echo e(request()->route('genre') == 'animasi' ? 'btn-danger' : 'btn-outline-light'); ?>">Animasi</a>
          <a href="<?php echo e(url('/films/series/biografi')); ?>" class="btn btn-sm <?php echo e(request()->route('genre') == 'biografi' ? 'btn-danger' : 'btn-outline-light'); ?>">Biografi</a>
          <a href="<?php echo e(url('/films/series/drama')); ?>" class="btn btn-sm <?php echo e(request()->route('genre') == 'drama' ? 'btn-danger' : 'btn-outline-light'); ?>">Drama</a>
          <a href="<?php echo e(url('/films/series/fantasi')); ?>" class="btn btn-sm <?php echo e(request()->route('genre') == 'fantasi' ? 'btn-danger' : 'btn-outline-light'); ?>">Fantasi</a>
          <a href="<?php echo e(url('/films/series/horror')); ?>" class="btn btn-sm <?php echo e(request()->route('genre') == 'horror' ? 'btn-danger' : 'btn-outline-light'); ?>">Horror</a>
          <a href="<?php echo e(url('/films/series/keluarga')); ?>" class="btn btn-sm <?php echo e(request()->route('genre') == 'keluarga' ? 'btn-danger' : 'btn-outline-light'); ?>">Keluarga</a>
          <a href="<?php echo e(url('/films/series/komedi')); ?>" class="btn btn-sm <?php echo e(request()->route('genre') == 'komedi' ? 'btn-danger' : 'btn-outline-light'); ?>">Komedi</a>
          <a href="<?php echo e(url('/films/series/misteri')); ?>" class="btn btn-sm <?php echo e(request()->route('genre') == 'misteri' ? 'btn-danger' : 'btn-outline-light'); ?>">Misteri</a>
          <a href="<?php echo e(url('/films/series/musik')); ?>" class="btn btn-sm <?php echo e(request()->route('genre') == 'musik' ? 'btn-danger' : 'btn-outline-light'); ?>">Musik</a>
          <a href="<?php echo e(url('/films/series/petualangan')); ?>" class="btn btn-sm <?php echo e(request()->route('genre') == 'petualangan' ? 'btn-danger' : 'btn-outline-light'); ?>">Petualangan</a>
          <a href="<?php echo e(url('/films/series/romantis')); ?>" class="btn btn-sm <?php echo e(request()->route('genre') == 'romantis' ? 'btn-danger' : 'btn-outline-light'); ?>">Romantis</a>
          <a href="<?php echo e(url('/films/series/sejarah')); ?>" class="btn btn-sm <?php echo e(request()->route('genre') == 'sejarah' ? 'btn-danger' : 'btn-outline-light'); ?>">Sejarah</a>
          <a href="<?php echo e(url('/films/series/thriller')); ?>" class="btn btn-sm <?php echo e(request()->route('genre') == 'thriller' ? 'btn-danger' : 'btn-outline-light'); ?>">Thriller</a>
        </div>
        <div>
          <button class="btn btn-secondary mb-3 mt-2" style="background-color: #1a1a1a; border: 0;"><i class="bi bi-film"></i> Showing <?php echo e($total_films); ?> Results</button>
        </div>
        <?php $__currentLoopData = $series; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($d['type'] == 'Serial'): ?>
        <div class="col-md-3">
            <div class="card-film my-2 shadow-lg">
                <p class="position-absolute m-2 fw-bold <?php echo e($d['type'] == 'Movie' ? 'btn btn-info' : 'btn btn-warning'); ?>">
                  <?php if($d['type'] == 'Serial'): ?>
                    Series
                  <?php else: ?>
                    <?php echo e($d['type']); ?>

                  <?php endif; ?>
              </p>
                <p class="position-absolute end-0 m-2 fw-bold <?php echo e($d['age_rating'] == 'All Ages' ? 'btn btn-success' : ($d['age_rating'] == '13+' ? 'btn btn-warning' : 'btn btn-danger')); ?>">
                  <?php if($d['age_rating'] == 'All Ages'): ?>
                    All
                  <?php else: ?>
                    <?php echo e($d['age_rating']); ?>

                  <?php endif; ?>
              </p>
                <img src="<?php echo e($d['image']); ?>" alt="Film" class="card-img-top img-film">
                <div class="card-body">
                    <h4 class="fw-bold txt-title"><?php echo e($d['title']); ?></h4>
                    <div class="d-flex justify-content-between">
                        <div>
                            <span class="txt-released">Released: </span><span class="fw-bold"><?php echo e($d['release_year']); ?></span><br>
                            <?php if(isset($d['duration'])): ?>
                              <span class="txt-duration">Duration: </span><span class="txt-ds"><?php echo e($d['duration']); ?> Min</span><br>
                            <?php else: ?>
                              <span class="txt-duration">Duration: </span><span class="txt-ds"><?php echo e($d['seasons']); ?> Seasons</span><br>
                            <?php endif; ?>
                        </div>
                        <div class="text-end">
                            <div style="color:#ffd900;">
                                <?php if($d['rating'] == 1): ?>
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                                <?php elseif($d['rating'] == 1.5): ?>
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                                <?php elseif($d['rating'] == 2): ?>
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                                <?php elseif($d['rating'] == 2.5): ?>
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                                <?php elseif($d['rating'] == 3): ?>
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                                <?php elseif($d['rating'] == 3.5): ?>
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i><i class="bi bi-star"></i>
                                <?php elseif($d['rating'] == 4): ?>
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i>
                                <?php elseif($d['rating'] == 4.5): ?>
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
                                <?php elseif($d['rating'] == 5): ?>
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                <?php endif; ?>
                            </div>
                            <div class="text-nowrap">
                              <span class="txt-languages">Languages:</span> 
                              <?php $__currentLoopData = $d["languages"]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $languages): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                  <span class="txt-isi-languages"><?php echo e($languages); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <br>
                                </div>
                        </div>
                      </div>
                      <b class="txt-duration">Genre:</b>
                      <?php $__currentLoopData = $d["genre"]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $genre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="txt-genre"><?php echo e($genre); ?></span>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      <br>
                      <b class="txt-duration">Starring:</b><br>
                      <?php $__currentLoopData = $d["cast"]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $cast): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($i == 0): ?>
                          <span class='txt-starring'><?php echo e($cast["name"]); ?> as <?php echo e($cast["role"]); ?>,</span>
                        <?php else: ?>
                          <span class='txt-starring'><?php echo e($cast["name"]); ?> as <?php echo e($cast["role"]); ?></span>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <br>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
 </div>
<!-- Film End -->
<!-- Footer -->
 <footer>
    <div class="container text-center p-2">
        <img src="<?php echo e(url('asset_tugas/logo.png')); ?>" alt="Netflix" height="50">
        <p class="text-white">
            &copy; Netflix. All rights reserved.
            <br>
            224117122 - Bryan Eka Santoso
        </p>
    </div>
 </footer>
<!-- Footer End -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html><?php /**PATH C:\laragon\www\TugasM5\TugasM5\resources\views/series.blade.php ENDPATH**/ ?>