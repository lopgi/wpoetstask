<?php
require_once __DIR__ . '/includes/functions.php';

$categories = fetch_categories();
$slidesByCat = fetch_all_slides_grouped();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(SITE_TITLE) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" rel="stylesheet">
    <link href="<?= e(BASE_URL) ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= e(BASE_URL) ?>/">WPoets <span class="text-warning">Task</span></a>
        <a class="btn btn-outline-light btn-sm ms-auto" href="<?= e(BASE_URL) ?>/admin/">Admin</a>
    </div>
</nav>

<header class="page-header py-5 text-center">
    <div class="container">
        <h1 class="display-6 fw-semibold mb-2">What we do</h1>
        <p class="text-muted mb-0">Pick a category to explore the work.</p>
    </div>
</header>

<section class="three-col py-4 py-md-5">
    <div class="container">

        <!-- ============ WEB VIEW (3-column tabs + slider + image) ============ -->
        <div class="row g-4 web-view d-none d-md-flex">
            <!-- Column 1: tabs -->
            <div class="col-md-3">
                <ul class="nav flex-column nav-pills tab-list" role="tablist">
                    <?php foreach ($categories as $i => $cat): ?>
                        <li class="nav-item">
                            <button class="nav-link <?= $i === 0 ? 'active' : '' ?>"
                                    data-cat="<?= (int)$cat['id'] ?>"
                                    type="button">
                                <?php if (!empty($cat['icon'])): ?>
                                    <i class="fa-solid <?= e($cat['icon']) ?> me-2"></i>
                                <?php endif; ?>
                                <?= e($cat['name']) ?>
                            </button>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Column 2: slider (controls live here) -->
            <div class="col-md-5">
                <div class="slider-wrap">
                    <?php foreach ($categories as $i => $cat): ?>
                        <div class="slider-for-cat <?= $i === 0 ? 'is-active' : '' ?>" data-cat="<?= (int)$cat['id'] ?>">
                            <?php foreach (($slidesByCat[$cat['id']] ?? []) as $slide): ?>
                                <div class="slide" data-image="<?= e($slide['image']) ?>">
                                    <h3 class="slide-title"><?= e($slide['title']) ?></h3>
                                    <p class="slide-desc"><?= e($slide['description']) ?></p>
                                </div>
                            <?php endforeach; ?>
                            <?php if (empty($slidesByCat[$cat['id']])): ?>
                                <div class="slide empty"><em>No slides yet for this category.</em></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Column 3: 1:1 image -->
            <div class="col-md-4">
                <div class="image-frame">
                    <img id="featured-image" src="" alt="Featured visual">
                </div>
            </div>
        </div>

        <!-- ============ MOBILE VIEW (accordion + slider w/ bg images) ============ -->
        <div class="mobile-view d-md-none">
            <div class="accordion" id="catAccordion">
                <?php foreach ($categories as $i => $cat):
                    $hid = 'h-' . $cat['id'];
                    $cid = 'c-' . $cat['id'];
                    $open = $i === 0;
                ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="<?= e($hid) ?>">
                            <button class="accordion-button <?= $open ? '' : 'collapsed' ?>"
                                    type="button" data-bs-toggle="collapse"
                                    data-bs-target="#<?= e($cid) ?>"
                                    aria-expanded="<?= $open ? 'true' : 'false' ?>"
                                    aria-controls="<?= e($cid) ?>">
                                <?php if (!empty($cat['icon'])): ?>
                                    <i class="fa-solid <?= e($cat['icon']) ?> me-2"></i>
                                <?php endif; ?>
                                <?= e($cat['name']) ?>
                            </button>
                        </h2>
                        <div id="<?= e($cid) ?>" class="accordion-collapse collapse <?= $open ? 'show' : '' ?>"
                             aria-labelledby="<?= e($hid) ?>" data-bs-parent="#catAccordion">
                            <div class="accordion-body p-0">
                                <div class="mobile-slider" data-cat="<?= (int)$cat['id'] ?>">
                                    <?php foreach (($slidesByCat[$cat['id']] ?? []) as $slide): ?>
                                        <div class="m-slide" style="background-image:url('<?= e($slide['image']) ?>')">
                                            <div class="m-slide-inner">
                                                <h3><?= e($slide['title']) ?></h3>
                                                <p><?= e($slide['description']) ?></p>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    <?php if (empty($slidesByCat[$cat['id']])): ?>
                                        <div class="m-slide empty"><div class="m-slide-inner"><em>No slides yet.</em></div></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>

<footer class="text-center text-muted py-4 small">
    Built for the WPoets full-stack test.
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script src="<?= e(BASE_URL) ?>/assets/js/main.js"></script>
</body>
</html>
