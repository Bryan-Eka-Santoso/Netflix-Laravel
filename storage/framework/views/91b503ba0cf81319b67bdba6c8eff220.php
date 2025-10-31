<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netflix - Reviews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="<?php echo e(url('css/style.css')); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body class="bg-reviews">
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


            <input type="radio" class="btn-check" name="btnradio" id="btnradio2" autocomplete="off">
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

<div class="container-fluid">
    <div class="row py-3" style="background-color: #2a2a2a">
        <div class="d-flex mt-3 text-white gap-2 align-items-center mb-2 justify-content-center">
          <i class="bi bi-funnel-fill"></i> <span class="fw-bold">Filter Reviews : </span>
          <a href="<?php echo e(url('/reviews')); ?>" class="btn btn-sm <?php echo e(request()->routeIs('reviews') && !request()->route('req') ? 'btn-danger' : 'btn-outline-light'); ?>"><i class="bi bi-film"></i> All Reviews</a>
          <a href="<?php echo e(url('/reviews/top-reviewed')); ?>" class="btn btn-sm <?php echo e(request()->route('req') == 'top-reviewed' ? 'btn-danger' : 'btn-outline-light'); ?>"><i class="bi bi-hand-thumbs-up-fill"></i> Top Reviewed</a>
          <a href="<?php echo e(url('/reviews/5-stars')); ?>" class="btn btn-sm <?php echo e(request()->route('req') == '5-stars' ? 'btn-danger' : 'btn-outline-light'); ?>"><i class="bi bi-star-fill"></i> 5 Stars (>4)</a>
          <a href="<?php echo e(url('/reviews/4-stars')); ?>" class="btn btn-sm <?php echo e(request()->route('req') == '4-stars' ? 'btn-danger' : 'btn-outline-light'); ?>"><i class="bi bi-star-fill"></i> 4 Stars (3-4)</a>
          <a href="<?php echo e(url('/reviews/3-stars')); ?>" class="btn btn-sm <?php echo e(request()->route('req') == '3-stars' ? 'btn-danger' : 'btn-outline-light'); ?>"><i class="bi bi-star-fill"></i> 3 Stars (≤3)</a>
        </div>
        <div class="text-center my-2">
            <button class="btn btn-dark btn-sm fw-semibold"><i class="bi bi-chat-left-quote"></i> Showing <?php echo e($totalReviews); ?> Reviews</button>
        </div>
    </div>
    <div class="container">
    <?php $__currentLoopData = $films; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="row d-flex align-items-center my-3">
        <div class="col-2">
            <img src="<?php echo e($d['image']); ?>" alt="" height="200" width="130" class="rounded">
        </div>
        <div class="col-8">
            <div class="d-flex align-items-center gap-2">
                <h3 class="text-danger"><?php echo e($d['title']); ?></h3>
                <button class="fw-bold btn-sm <?php echo e($d['type'] == 'Movie' ? 'btn btn-info' : 'btn btn-warning'); ?>">
                      <?php if($d['type'] == 'Serial'): ?>
                        Series
                      <?php else: ?>
                        <?php echo e($d['type']); ?>

                      <?php endif; ?>
                  </button>
                    <button class="fw-bold btn-sm <?php echo e($d['age_rating'] == 'All Ages' ? 'btn btn-success' : ($d['age_rating'] == '13+' ? 'btn btn-warning' : 'btn btn-danger')); ?>">
                      <?php if($d['age_rating'] == 'All Ages'): ?>
                        All
                      <?php else: ?>
                        <?php echo e($d['age_rating']); ?>

                      <?php endif; ?>
                  </button>
            </div>
            <div class="d-flex text-white gap-3 my-2">
                <div>
                    <i class="bi bi-calendar-week"></i> <?php echo e($d['release_year']); ?>

                </div>
                <div>
                    <i class="bi bi-star-fill text-warning"></i> <?php echo e($d['rating']); ?>/5
                </div>
                <div>
                    <i class="bi bi-chat-left-quote"></i> <?php echo e($d['review_count']); ?> Reviews
                </div>
            </div>
            <div class="d-flex gap-1">
                <?php $__currentLoopData = $d["genre"]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $genre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="txt-genre"><?php echo e($genre); ?></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <div class="row">
            <?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($r['film_id'] == $d['id']): ?> 
                <div class="col-6">
                    <div class="card card-review p-3 my-3 text-white">
                        <div class="d-flex justify-content-between">
                            <div><h5 class="fw-bold"><i class="bi bi-person-circle text-danger"></i> <?php echo e($r['reviewer_name']); ?></h5></div>
                            <div class="text-warning">
                                <?php if($r['rating_given'] == 1): ?>
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                                <?php elseif($r['rating_given'] == 1.5): ?>
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                                <?php elseif($r['rating_given'] == 2): ?>
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                                <?php elseif($r['rating_given'] == 2.5): ?>
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                                <?php elseif($r['rating_given'] == 3): ?>
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                                <?php elseif($r['rating_given'] == 3.5): ?>
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i><i class="bi bi-star"></i>
                                <?php elseif($r['rating_given'] == 4): ?>
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star"></i>
                                <?php elseif($r['rating_given'] == 4.5): ?>
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
                                <?php elseif($r['rating_given'] == 5): ?>
                                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-secondary"><i class="bi bi-calendar-week"></i> <?php echo e(date('F j, Y', strtotime($r['date']))); ?></span>
                            <span class="btn btn-sm btn-danger fw-bold"><?php echo e($r['rating_given']); ?>/5</span>
                        </div>
                        <div class="my-3">
                            <p><i class="bi bi-quote text-danger"></i> <?php echo e($r['review_text']); ?></p>
                        </div>
                        <div class="text-end">
                            <button class="btn btn-dark fw-semibold btn-sm"><i class="bi bi-hand-thumbs-up"></i> <?php echo e($r['helpful_count']); ?> Found This Helpful</button>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
 </div>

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
</html><?php /**PATH C:\laragon\www\TugasM5\TugasM5\resources\views/reviews.blade.php ENDPATH**/ ?>