<?php
$base = '../';
require '../includes/db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if ($name !== '') {
        try {
            $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->execute([$name]);
            $message = "Category added successfully.";
        } catch (PDOException $e) {
            $message = "Category already exists or could not be added.";
        }
    }
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll();

require '../includes/header.php';
require '../includes/sidebar.php';
?>

<h1>Categories</h1>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= e($message) ?></div>
    <?php endif; ?>

    <form method="POST" class="card p-3 mb-4">
        <label class="form-label">Category Name</label>
        <input type="text" name="name" class="form-control mb-3" required>
        <button class="btn btn-dark">Add Category</button>
    </form>

    <ul class="list-group">
        <?php foreach ($categories as $category): ?>
            <li class="list-group-item"><?= e($category['name']) ?></li>
        <?php endforeach; ?>
    </ul>
        </main>
    </div>
</div>

<?php require '../includes/footer.php'; ?>