<?php $current = basename($_SERVER['PHP_SELF']); ?>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block sidebar">
            <div class="position-sticky pt-4">
                <div class="sidebar-title">Admin Panel</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link <?= $current == 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $current == 'categories.php' ? 'active' : '' ?>" href="categories.php">
                            <i class="bi bi-tags"></i> Categories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $current == 'add_post.php' ? 'active' : '' ?>" href="add_post.php">
                            <i class="bi bi-plus-circle"></i> Add Post
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $current == 'posts.php' ? 'active' : '' ?>" href="posts.php">
                            <i class="bi bi-file-earmark-text"></i> Manage Posts
                        </a>
                    </li>
                    <li class="nav-item"><hr class="sidebar-divider"></li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?? '../' ?>index.php">
                            <i class="bi bi-globe"></i> View Site
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
