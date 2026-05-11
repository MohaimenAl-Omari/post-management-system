<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Groups</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                Welcome, <?= htmlspecialchars($user['Username'] ?? '') ?>
            </a>

            <div class="ms-auto">
                <form action="/NewLoginProject22/auth/logout" method="POST" class="d-inline">
                    <input type="hidden" name="controller" value="auth">
                    <input type="hidden" name="action" value="logout">
                    <button type="submit" class="btn btn-danger btn-sm shadow-sm">Logout</button>
                </form>
                <form action="/NewLoginProject22/auth/home" method="GET" class="d-inline">
                    <button type="submit" class="btn btn-success btn-sm shadow-sm">Home</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="mb-4">My Groups</h2>
        <div class="row g-4">
            <?php foreach ($data as $group): ?>
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($group['Group_Name']) ?></h5>
                            <p class="card-text"><strong>Created:</strong> <?= $group['Created_at'] ?></p>
                            <button class="btn btn-primary btn-sm" onclick="viewUsers(<?= $group['Group_ID'] ?>)">
                                View Users
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="modal fade" id="usersModal" tabindex="-1" aria-labelledby="usersModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="usersModalLabel">Group Users</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="usersModalBody">
                    <div class="text-center">Loading...</div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/NewLoginProject22/assets/js/viewusers.js"></script>
</body>

</html>