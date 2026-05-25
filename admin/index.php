<?php
require_once __DIR__ . '/../includes/functions.php';
$PAGE_TITLE = 'Dashboard';

$catCount   = (int)db()->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$slideCount = (int)db()->query('SELECT COUNT(*) FROM slides')->fetchColumn();
?>
<?php include __DIR__ . '/_layout.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Dashboard</h1>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="form-section">
            <div class="d-flex align-items-center">
                <i class="fa-solid fa-layer-group fa-2x text-warning me-3"></i>
                <div>
                    <div class="text-muted small">Categories</div>
                    <div class="h2 mb-0"><?= $catCount ?></div>
                </div>
                <a class="btn btn-outline-dark ms-auto" href="categories.php">Manage</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-section">
            <div class="d-flex align-items-center">
                <i class="fa-solid fa-images fa-2x text-warning me-3"></i>
                <div>
                    <div class="text-muted small">Slides</div>
                    <div class="h2 mb-0"><?= $slideCount ?></div>
                </div>
                <a class="btn btn-outline-dark ms-auto" href="slides.php">Manage</a>
            </div>
        </div>
    </div>
</div>

<div class="mt-4 text-muted small">
    Quick links: <a href="categories.php">Add a category</a> &middot; <a href="slides.php?action=new">Add a slide</a>
</div>

<?php include __DIR__ . '/_footer.php'; ?>
