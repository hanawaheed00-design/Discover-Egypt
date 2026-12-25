<?php
require 'includes/db.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT posts.*, categories.name AS category
     FROM posts
     JOIN categories ON posts.category_id = categories.id
     WHERE posts.id = ? AND posts.status = 'published'"
);

$stmt->execute([$id]);
$post = $stmt->fetch();

require 'includes/header.php';
?>

<div class="container py-5">

<?php if ($post): ?>

    <div class="card shadow">
        <img src="<?= e($post['image']) ?>"
             class="card-img-top"
             alt="<?= e($post['title']) ?>">

        <div class="card-body">
            <span class="badge bg-secondary">
                <?= e($post['category']) ?>
            </span>

            <h1 class="mt-3"><?= e($post['title']) ?></h1>

            <p><?= nl2br(e($post['content'])) ?></p>
        </div>
    </div>

<?php else: ?>

    <div class="alert alert-warning">Post not found.</div>

<?php endif; ?>

<a href="index.php" class="btn btn-dark mt-3">Back Home</a>

</div>

<?php require 'includes/footer.php'; ?>