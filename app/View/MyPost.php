<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Welcome, <?= htmlspecialchars($user['Username'] ?? '') ?></a>
            <div class="ms-auto">
                <form action="/NewLoginProject22/auth/logout" method="POST"
                    class="d-inline">
                    <button type="submit" class="btn btn-danger btn-sm shadow-sm">Logout</button>
                </form>
                <form action="/NewLoginProject22/auth/home" method="GET" class="d-inline">
                    <button type="submit" class="btn btn-success btn-sm shadow-sm">Home</button>
                </form>
            </div>

        </div>
    </nav>

    <!-- Posts Section -->
    <div class="container mt-4">
        <h5>Your Posts</h5>
        <?php if (!empty($posts)): ?>
            <?php foreach ($posts as $post): ?>
                <div class="card shadow-sm mb-3 p-3" data-post-id="<?= $post['Post_ID'] ?>">
                    <p class="post-content"><?= htmlspecialchars($post['content']) ?></p>
                    <small class="text-muted">Posted on <?= htmlspecialchars($post['Created_at']) ?></small>

                    <div class="mt-2 d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-warning edit-btn" data-bs-toggle="modal"
                            data-bs-target="#editModal" data-post-id="<?= $post['Post_ID'] ?>"
                            data-post-content="<?= htmlspecialchars($post['content'], ENT_QUOTES) ?>">Edit</button>

                        <form class="delete-form d-inline" data-post-id="<?= $post['Post_ID'] ?>">
                            <input type="hidden" name="post_id" value="<?= $post['Post_ID'] ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>

                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted">You have no posts yet.</p>
        <?php endif; ?>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editPostForm">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Post</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="post_id" id="modalPostID">
                        <textarea name="content" class="form-control" id="modalPostContent" rows="5"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/NewLoginProject22/assets/js/mypost.js"></script>

</body>

</html>