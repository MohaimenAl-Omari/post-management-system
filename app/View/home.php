<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">
    <!-- ---------------------------------------------------------------------------------------- -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                Welcome, <?= htmlspecialchars($user['Username'] ?? '') ?>
            </a>
            <div class="ms-auto">
                <form action="/NewLoginProject22/auth/logout" method="POST" class="d-inline">
                    <button type="submit" class="btn btn-danger btn-sm shadow-sm">Logout</button>
                </form>
                <form action="/NewLoginProject22/post/mypost" method="POST" class="d-inline me-2">
                    <input type="hidden" name="user_id" value="<?= $user['ID'] ?>">
                    <button type="submit" class="btn btn-success btn-sm shadow-sm">My Posts</button>
                </form>
                <form action="/NewLoginProject22/group/getUserGroups" method="POST" class="d-inline me-2">
                    <input type="hidden" name="user_id" value="<?= $user['ID'] ?>">
                    <button type="submit" class="btn btn-success btn-sm shadow-sm">My Groups</button>
                </form>
            </div>
        </div>
    </nav>
    <!-- ---------------------------------------------------------------------------------------- -->

    <div class="container mt-5">
        <div class="row">
            <!-- ---------------------------------------------------------------------------------------- -->
            <!-- Groups -->
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-header bg-secondary text-white fw-bold">All Groups</div>
                    <div class="list-group list-group-flush">
                        <?php foreach ($allGroups as $group): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center"
                                id="group-<?= $group['Group_ID'] ?>">
                                <?= htmlspecialchars($group['Group_Name']) ?>
                                <button type="button" class="btn btn-sm btn-success join-btn"
                                    data-group-id="<?= $group['Group_ID'] ?>"
                                    data-user-id="<?= $user['ID'] ?>">Join</button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <!-- ---------------------------------------------------------------------------------------- -->
            
            <!-- ---------------------------------------------------------------------------------------- -->
            <!-- Posts -->
            <div class="col-md-9">
                <div class="card shadow-sm p-4">
                    <h4 class="mb-3">Create a Post</h4>
                    <form id="postForm">
                        <input type="hidden" name="user_id" value="<?= $user['ID'] ?>">
                        <div class="mb-3">
                            <textarea class="form-control" id="postContent" name="content" rows="3"
                                placeholder="What's on your mind?"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Post</button>
                    </form>
                </div>
                <template id="post-template">
                    <div class="card shadow-sm mb-4 post-item">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <img src="/NewLoginProject22/uploads/default-avatar.png" class="rounded-circle me-3" width="50" height="50">
                                <div>
                                    <h6 class="mb-0 post-username"></h6>
                                    <small class="text-muted post-time"></small>
                                </div>
                            </div>
                            <p class="post-content"></p>
                            <div class="mt-4">
                                <h6 class="text-muted">Comments</h6>
                                <div class="comments-list mb-3"></div>
                                <form class="commentForm d-flex">
                                    <input type="hidden" name="user_id" value="">
                                    <input type="hidden" name="post_id" value="">
                                    <input type="text" name="content" class="form-control me-2" placeholder="Write a comment...">
                                    <button type="submit" class="btn btn-sm btn-primary">Comment</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </template>

                <hr class="my-5">
                <h3 class="mb-4">Latest Posts</h3>
                <div id="postsContainer">
                    <?php foreach ($posts as $post): ?>
                        <div class="card shadow-sm mb-4 post-item">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <img src="/NewLoginProject22/uploads/<?= htmlspecialchars($post['Photo'] ?? 'default-avatar.png') ?>"
                                        class="rounded-circle me-3" width="50" height="50">
                                    <div>
                                        <h6 class="mb-0"><?= htmlspecialchars($post['Username'] ?? '') ?></h6>
                                        <small class="text-muted"><?= htmlspecialchars($post['Created_at'] ?? '') ?></small>
                                    </div>
                                </div>
                                <p class="post-content"><?= htmlspecialchars($post['content'] ?? '') ?></p>

                                <div class="mt-4">
                                    <h6 class="text-muted">Comments</h6>
                                    <div class="comments-list mb-3">
                                        <?php foreach ($post['comments'] as $comment): ?>
                                            <?php
                                            $isPostOwner = $user['ID'] === $post['User_ID'];
                                            $isCommentOwner = $user['ID'] == $comment['CommentUserID'];
                                            ?>
                                            <div class="d-flex align-items-start mb-2 comment-item"
                                                data-comment-id="<?= $comment['comment_ID'] ?>">
                                                <img src="/NewLoginProject22/uploads/<?= htmlspecialchars($comment['Photo'] ?? 'default-avatar.png') ?>"
                                                    class="rounded-circle me-2" width="35" height="35">
                                                <div class="flex-grow-1">
                                                    <strong><?= htmlspecialchars($comment['Username'] ?? 'Unknown') ?></strong>
                                                    <div class="comment-text mt-1"><?= htmlspecialchars($comment['content'] ?? '') ?></div>
                                                    <?php if ($isCommentOwner || $isPostOwner): ?>
                                                        <div class="comment-actions mt-1">
                                                            <?php if ($isCommentOwner): ?>
                                                                <button class="btn btn-sm btn-link text-primary edit-comment-btn">Edit</button>
                                                            <?php endif; ?>
                                                            <button class="btn btn-sm btn-link text-danger delete-comment-btn">Delete</button>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <form class="commentForm d-flex" data-post-id="<?= $post['Post_ID'] ?>">
                                        <input type="hidden" name="user_id" value="<?= $user['ID'] ?>">
                                        <input type="hidden" name="post_id" value="<?= $post['Post_ID'] ?>">
                                        <input type="text" name="content" class="form-control me-2"
                                            placeholder="Write a comment...">
                                        <button type="submit" class="btn btn-sm btn-primary">Comment</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <!-- ---------------------------------------------------------------------------------------- -->
        </div>
    </div>

    <!-- ---------------------------------------------------------------------------------------- -->
    <!-- Edit Comment Modal -->
    <div class="modal fade" id="editCommentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editCommentForm">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Comment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="editCommentId" name="comment_id">
                        <textarea id="editCommentContent" name="content" class="form-control" rows="3"></textarea>
                        <input type="hidden" id="editCommentUserId" name="user_id" value="<?= $user['ID'] ?>">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <template id="comment-template">
        <div class="d-flex align-items-start mb-2 comment-item">
            <img src="/NewLoginProject22/uploads/default-avatar.png" class="rounded-circle me-2" width="35" height="35">
            <div class="flex-grow-1">
                <strong class="comment-username"></strong>
                <div class="comment-text mt-1"></div>
                <div class="comment-actions mt-1">
                    <button class="btn btn-sm btn-link text-primary edit-comment-btn">Edit</button>
                    <button class="btn btn-sm btn-link text-danger delete-comment-btn">Delete</button>
                </div>
            </div>
        </div>
    </template>
    <!-- ---------------------------------------------------------------------------------------- -->

    <script src="/NewLoginProject22/assets/js/home.js"></script>
</body>

</html>