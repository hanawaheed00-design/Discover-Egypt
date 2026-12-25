<?php
$base = '../';
require '../includes/db.php';

$posts = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$categories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();

require '../includes/header.php';
require '../includes/sidebar.php';
?>

<h1>Admin Dashboard</h1>

<div class="row g-3 mt-3">

    <div class="col-md-6">
        <div class="card p-4 shadow">
            <h4>Total Posts</h4>
            <h2><?= $posts ?></h2>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-4 shadow">
            <h4>Total Categories</h4>
            <h2><?= $categories ?></h2>
        </div>
    </div>

</div>

</main>
</div>
</div>

<?php require '../includes/footer.php'; ?>
