<?php
require_once __DIR__ . '/../includes/functions.php';
$PAGE_TITLE = 'Slides';

$action  = $_GET['action'] ?? 'list';
$id      = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$editing = null;

$cats = fetch_categories();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $op = $_POST['op'] ?? '';

    if ($op === 'save') {
        $pid         = (int)($_POST['id'] ?? 0);
        $categoryId  = (int)($_POST['category_id'] ?? 0);
        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $imageUrl    = trim($_POST['image_url'] ?? '');
        $order       = (int)($_POST['sort_order'] ?? 0);

        $errors = [];
        if ($categoryId <= 0) $errors[] = 'Pick a category.';
        if ($title === '')    $errors[] = 'Title is required.';

        $existingImage = null;
        if ($pid > 0) {
            $st = db()->prepare('SELECT image FROM slides WHERE id=?');
            $st->execute([$pid]);
            $existingImage = $st->fetchColumn();
        }

        try {
            $uploaded = handle_image_upload('image_file', $existingImage);
            $finalImage = $imageUrl !== '' ? $imageUrl : $uploaded;
            if (!$finalImage) $errors[] = 'Provide an image URL or upload a file.';
        } catch (Throwable $ex) {
            $errors[] = $ex->getMessage();
        }

        if ($errors) {
            foreach ($errors as $msg) flash_set('error', $msg);
            redirect('slides.php' . ($pid ? '?action=edit&id=' . $pid : '?action=new'));
        }

        if ($pid > 0) {
            $st = db()->prepare('UPDATE slides SET category_id=?, title=?, description=?, image=?, sort_order=? WHERE id=?');
            $st->execute([$categoryId, $title, $description, $finalImage, $order, $pid]);
            flash_set('success', 'Slide updated.');
        } else {
            $st = db()->prepare('INSERT INTO slides (category_id, title, description, image, sort_order) VALUES (?,?,?,?,?)');
            $st->execute([$categoryId, $title, $description, $finalImage, $order]);
            flash_set('success', 'Slide added.');
        }
        redirect('slides.php');
    }

    if ($op === 'delete') {
        $pid = (int)($_POST['id'] ?? 0);
        $st = db()->prepare('DELETE FROM slides WHERE id=?');
        $st->execute([$pid]);
        flash_set('success', 'Slide deleted.');
        redirect('slides.php');
    }
}

if ($action === 'edit' && $id) {
    $st = db()->prepare('SELECT * FROM slides WHERE id=?');
    $st->execute([$id]);
    $editing = $st->fetch();
    if (!$editing) { flash_set('error', 'Slide not found.'); redirect('slides.php'); }
}

$slides = db()->query(
    'SELECT s.*, c.name AS category_name FROM slides s
     JOIN categories c ON c.id = s.category_id
     ORDER BY c.sort_order, s.sort_order, s.id'
)->fetchAll();
?>
<?php include __DIR__ . '/_layout.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Slides</h1>
    <?php if ($action === 'list'): ?>
        <a class="btn btn-warning" href="?action=new"><i class="fa-solid fa-plus me-1"></i> New slide</a>
    <?php else: ?>
        <a class="btn btn-outline-secondary" href="slides.php">Back to list</a>
    <?php endif; ?>
</div>

<?php if ($action === 'new' || $action === 'edit'): ?>

    <?php if (!$cats): ?>
        <div class="alert alert-warning">Add at least one category first.</div>
    <?php endif; ?>

    <div class="form-section">
        <form method="post" action="slides.php" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="op" value="save">
            <input type="hidden" name="id" value="<?= (int)($editing['id'] ?? 0) ?>">

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">— Select —</option>
                        <?php foreach ($cats as $c): ?>
                            <option value="<?= (int)$c['id'] ?>"
                                <?= (int)($editing['category_id'] ?? 0) === (int)$c['id'] ? 'selected' : '' ?>>
                                <?= e($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Title</label>
                    <input type="text" class="form-control" name="title" required
                           value="<?= e($editing['title'] ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Sort order</label>
                    <input type="number" class="form-control" name="sort_order"
                           value="<?= (int)($editing['sort_order'] ?? 0) ?>">
                </div>

                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="3"><?= e($editing['description'] ?? '') ?></textarea>
                </div>

                <div class="col-md-7">
                    <label class="form-label">Image URL</label>
                    <input type="url" class="form-control" name="image_url"
                           value="<?= e($editing['image'] ?? '') ?>"
                           placeholder="https://...">
                    <div class="form-text">Paste a URL (square 1:1 works best) or upload below.</div>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Or upload an image</label>
                    <input type="file" class="form-control" name="image_file" accept="image/*">
                </div>

                <?php if (!empty($editing['image'])): ?>
                    <div class="col-12">
                        <div class="text-muted small mb-1">Current image</div>
                        <img src="<?= e($editing['image']) ?>" class="admin-thumb" style="width:120px;height:120px">
                    </div>
                <?php endif; ?>
            </div>

            <div class="mt-4">
                <button class="btn btn-dark" type="submit" <?= $cats ? '' : 'disabled' ?>>Save</button>
                <a class="btn btn-link" href="slides.php">Cancel</a>
            </div>
        </form>
    </div>

<?php else: ?>

    <div class="form-section p-0">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th style="width:80px">Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th style="width:90px">Order</th>
                    <th style="width:200px" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$slides): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No slides yet.</td></tr>
                <?php endif; ?>
                <?php foreach ($slides as $s): ?>
                    <tr>
                        <td><img class="admin-thumb" src="<?= e($s['image']) ?>" alt=""></td>
                        <td>
                            <div class="fw-medium"><?= e($s['title']) ?></div>
                            <div class="text-muted small"><?= e(mb_strimwidth($s['description'] ?? '', 0, 80, '…')) ?></div>
                        </td>
                        <td><?= e($s['category_name']) ?></td>
                        <td><?= (int)$s['sort_order'] ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-dark" href="?action=edit&id=<?= (int)$s['id'] ?>">Edit</a>
                            <form method="post" action="slides.php" class="d-inline"
                                  onsubmit="return confirm('Delete this slide?');">
                                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="op" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                                <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php endif; ?>

<?php include __DIR__ . '/_footer.php'; ?>
