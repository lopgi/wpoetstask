<?php
require_once __DIR__ . '/../includes/functions.php';
$PAGE_TITLE = 'Categories';

$action = $_GET['action'] ?? 'list';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$editing = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $op = $_POST['op'] ?? '';

    if ($op === 'save') {
        $pid   = (int)($_POST['id'] ?? 0);
        $name  = trim($_POST['name'] ?? '');
        $icon  = trim($_POST['icon'] ?? '');
        $order = (int)($_POST['sort_order'] ?? 0);

        if ($name === '') {
            flash_set('error', 'Name is required.');
            redirect('categories.php' . ($pid ? '?action=edit&id=' . $pid : '?action=new'));
        }

        if ($pid > 0) {
            $st = db()->prepare('UPDATE categories SET name=?, icon=?, sort_order=? WHERE id=?');
            $st->execute([$name, $icon ?: null, $order, $pid]);
            flash_set('success', 'Category updated.');
        } else {
            $st = db()->prepare('INSERT INTO categories (name, icon, sort_order) VALUES (?,?,?)');
            $st->execute([$name, $icon ?: null, $order]);
            flash_set('success', 'Category added.');
        }
        redirect('categories.php');
    }

    if ($op === 'delete') {
        $pid = (int)($_POST['id'] ?? 0);
        $st = db()->prepare('DELETE FROM categories WHERE id=?');
        $st->execute([$pid]);
        flash_set('success', 'Category deleted.');
        redirect('categories.php');
    }
}

if ($action === 'edit' && $id) {
    $st = db()->prepare('SELECT * FROM categories WHERE id=?');
    $st->execute([$id]);
    $editing = $st->fetch();
    if (!$editing) { flash_set('error', 'Category not found.'); redirect('categories.php'); }
}

$cats = fetch_categories();
?>
<?php include __DIR__ . '/_layout.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Categories</h1>
    <?php if ($action === 'list'): ?>
        <a class="btn btn-warning" href="?action=new"><i class="fa-solid fa-plus me-1"></i> New category</a>
    <?php else: ?>
        <a class="btn btn-outline-secondary" href="categories.php">Back to list</a>
    <?php endif; ?>
</div>

<?php if ($action === 'new' || $action === 'edit'): ?>
    <div class="form-section">
        <form method="post" action="categories.php">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="op" value="save">
            <input type="hidden" name="id" value="<?= (int)($editing['id'] ?? 0) ?>">

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" class="form-control" name="name" required
                           value="<?= e($editing['name'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Icon class <small class="text-muted">(Font Awesome, e.g. fa-code)</small></label>
                    <input type="text" class="form-control" name="icon"
                           value="<?= e($editing['icon'] ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Sort order</label>
                    <input type="number" class="form-control" name="sort_order"
                           value="<?= (int)($editing['sort_order'] ?? 0) ?>">
                </div>
            </div>

            <div class="mt-4">
                <button class="btn btn-dark" type="submit">Save</button>
                <a class="btn btn-link" href="categories.php">Cancel</a>
            </div>
        </form>
    </div>

<?php else: ?>

    <div class="form-section p-0">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th style="width:60px">#</th>
                    <th>Name</th>
                    <th>Icon</th>
                    <th style="width:100px">Order</th>
                    <th style="width:200px" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$cats): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No categories yet.</td></tr>
                <?php endif; ?>
                <?php foreach ($cats as $c): ?>
                    <tr>
                        <td><?= (int)$c['id'] ?></td>
                        <td><?= e($c['name']) ?></td>
                        <td>
                            <?php if (!empty($c['icon'])): ?>
                                <i class="fa-solid <?= e($c['icon']) ?> me-1"></i> <code><?= e($c['icon']) ?></code>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td><?= (int)$c['sort_order'] ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-dark" href="?action=edit&id=<?= (int)$c['id'] ?>">Edit</a>
                            <form method="post" action="categories.php" class="d-inline"
                                  onsubmit="return confirm('Delete this category? Its slides will be removed too.');">
                                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="op" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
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
