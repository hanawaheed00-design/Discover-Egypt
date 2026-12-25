<?php
require 'includes/db.php';

$q = trim($_GET['q'] ?? '');
$category = (int)($_GET['category'] ?? 0);

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

$sql = "SELECT posts.*, categories.name AS category
        FROM posts
        JOIN categories ON posts.category_id = categories.id
        WHERE posts.status = 'published'";

$params = [];

if ($q !== '') {
    $sql .= " AND (categories.name LIKE ? OR posts.title LIKE ?)";
    $params[] = '%' . $q . '%';
    $params[] = '%' . $q . '%';
}

if ($category > 0) {
    $sql .= " AND categories.id = ?";
    $params[] = $category;
}

$sql .= " ORDER BY posts.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll();

require 'includes/header.php';
?>

<section class="hero">
    <div>
        <h1>Discover Egypt</h1>
        <p>Explore the beauty, history and culture of Egypt</p>
        <a href="#places" class="btn btn-warning mt-3">Explore Places</a>
    </div>
</section>

<div class="container py-5" id="places">

    <h2 class="section-title text-center">Discover Amazing Places</h2>

    <form method="GET" action="index.php" class="row g-2 justify-content-center search-box">

        <div class="col-md-5">
            <input type="text" name="q" class="form-control"
                   placeholder="Search by category or place name"
                   value="<?= e($q) ?>">
        </div>

        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="0">All categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>" <?= $category === (int)$cat['id'] ? 'selected' : '' ?>>
                        <?= e($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-dark w-100">Search</button>
        </div>

    </form>

    <?php if ($q !== '' || $category > 0): ?>
        <p class="text-center">
            <?= count($posts) ?> place(s) found
            <?php if ($q !== ''): ?>
                for "<?= e($q) ?>"
            <?php endif; ?>
            - <a href="index.php">show all</a>
        </p>
    <?php endif; ?>

    <div class="row g-4">

        <?php foreach ($posts as $post): ?>

        <div class="col-md-6 col-lg-3">
            <div class="card place-card shadow-sm h-100">

                <img src="<?= e($post['image']) ?>"
                     class="card-img-top"
                     alt="<?= e($post['title']) ?>">

                <div class="card-body">
                    <span class="badge bg-secondary">
                        <?= e($post['category']) ?>
                    </span>

                    <h5 class="mt-2">
                        <?= e($post['title']) ?>
                    </h5>

                    <p><?= e(substr($post['content'], 0, 75)) ?>...</p>

                    <a href="post.php?id=<?= (int)$post['id'] ?>"
                       class="btn btn-dark">
                       Read More
                    </a>
                </div>

            </div>
        </div>

        <?php endforeach; ?>

    </div>

    <?php if (!$posts): ?>
        <div class="alert alert-warning text-center">
            No places found. Try another word.
        </div>
    <?php endif; ?>

</div>

<?php require 'includes/footer.php'; ?>
