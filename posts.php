<?php
$base = '../';
require '../includes/db.php';

$sql = "SELECT posts.*, categories.name AS category
        FROM posts
        JOIN categories ON posts.category_id = categories.id
        ORDER BY posts.id DESC";

$posts = $pdo->query($sql)->fetchAll();

require '../includes/header.php';
require '../includes/sidebar.php';
?>

    <h1>Manage Posts</h1>

    <a href="add_post.php" class="btn btn-warning mb-3">Add New Post</a>

    <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($posts as $post): ?>
                <tr>
                    <td><?= e($post['title']) ?></td>
                    <td><?= e($post['category']) ?></td>
                    <td><?= e($post['status']) ?></td>
                    <td>
                        <a href="edit_post.php?id=<?= (int)$post['id'] ?>"
                           class="btn btn-warning btn-sm">Edit</a>

                        <form method="POST" action="delete_post.php"
                              onsubmit="return confirm('Delete this post?')"
                              class="d-inline">
                            <input type="hidden" name="id"
                                   value="<?= (int)$post['id'] ?>">
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
</div>
</div>

<?php require '../includes/footer.php'; ?>