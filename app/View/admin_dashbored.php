<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <link href="/NewLoginProject22/assets/css/admin_home.css" rel="stylesheet">
</head>

<body>
    
    <!-- -------------------------------------------------------------------------------------------------------------------------- -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-shield-alt fa-2x"></i>
            <h4><?= htmlspecialchars($user['Username'] ?? 'Admin') ?></h4>
        </div>
        <div class="sidebar-menu">
            <a href="#" data-section="usersSection" class="menu-link active">
                <i class="fas fa-users"></i> Users
            </a>
            <a href="#" data-section="postsSection" class="menu-link">
                <i class="fas fa-file-alt"></i> Posts
            </a>
            <a href="#" data-section="groupsSection" class="menu-link">
                <i class="fas fa-layer-group"></i> My Groups
            </a>
            <form action="/NewLoginProject22/auth/logout" method="POST">
                <button type="submit" class="menu-item"
                    style="background-color:#dc3545;width:100%;border:none;padding:10px;color:white;">
                    <input type="hidden" name="controller" value="auth">
                    <input type="hidden" name="action" value="logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>
    <!-- -------------------------------------------------------------------------------------------------------------------------- -->

    <!-- -------------------------------------------------------------------------------------------------------------------------- -->
    <div class="main-content">
        <!-- Users Section -->
        <div id="usersSection">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Users Management</h2>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
                    <i class="fas fa-plus"></i> Create User
                </button>
            </div>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Phone</th>
                        <th>Bio</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)):
                        foreach ($users as $user): ?>
                            <tr>
                                <td><?= $user['ID'] ?></td>
                                <td>
                                    <img src="/NewLoginProject22/uploads/<?= $user['Photo'] ?>" width="40" height="40"
                                        alt="<?= htmlspecialchars($user['Username']) ?>">
                                    <?= htmlspecialchars($user['Username']) ?>
                                </td>
                                <td><?= htmlspecialchars($user['Email']) ?></td>
                                <td><?= htmlspecialchars($user['Role']) ?></td>
                                <td><?= htmlspecialchars($user['Phoenumber']) ?></td>
                                <td><?= htmlspecialchars($user['Bio']) ?></td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#editUserModal<?= $user['ID'] ?>">Edit</a>
                                    <form action="/NewLoginProject22/app/Actions/AdminUsersAction/deleteUser.php" method="POST"
                                        style="display:inline;" onsubmit="return confirm('Delete?');">
                                        <input type="hidden" name="user_id" value="<?= $user['ID'] ?>">
                                        <button type="button" class="btn btn-sm btn-danger delete-user-btn"
                                            data-user-id="<?= $user['ID'] ?>">
                                            Delete
                                        </button>

                                    </form>
                                </td>
                            </tr>
                            <!-- Edit User Modal -->
                            <div class="modal fade" id="editUserModal<?= $user['ID'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5>Edit <?= htmlspecialchars($user['Username']) ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST" action="/NewLoginProject22/auth/editUser"
                                                enctype="multipart/form-data">
                                                <input type="hidden" name="controller" value="adminuser">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="user_id" value="<?= $user['ID'] ?>">
                                                <div class="mb-2"><label>Username</label>
                                                    <input type="text" name="username" class="form-control"
                                                        value="<?= htmlspecialchars($user['Username']) ?>" required>
                                                </div>
                                                <div class="mb-2"><label>Phone</label>
                                                    <input type="text" name="phone" class="form-control"
                                                        value="<?= htmlspecialchars($user['Phoenumber']) ?>">
                                                </div>
                                                <div class="mb-2"><label>Bio</label>
                                                    <textarea name="bio"
                                                        class="form-control"><?= htmlspecialchars($user['Bio']) ?></textarea>
                                                </div>
                                                <div class="mb-2"><label>Role</label>
                                                    <select name="role" class="form-control">
                                                        <option value="admin" <?= $user['Role'] === 'admin' ? 'selected' : '' ?>>Admin
                                                        </option>
                                                        <option value="user" <?= $user['Role'] === 'user' ? 'selected' : '' ?>>User
                                                        </option>
                                                    </select>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-success">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="7" class="text-center">No users found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>

        <!-- Posts Section -->
        <div id="postsSection" style="display:none;">
            <h2>Posts Management</h2>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Photo</th>
                        <th>Content</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($posts)):
                        foreach ($posts as $p): ?>
                            <tr>
                                <td><?= $p['Post_ID'] ?></td>
                                <td><?= htmlspecialchars($p['Username']) ?></td>
                                <td><img src="/NewLoginProject22/uploads/<?= $p['Photo'] ?>" width="40" height="40"></td>
                                <td><?= htmlspecialchars($p['content']) ?></td>
                                <td><?= $p['Created_at'] ?></td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#editPostModal<?= $p['Post_ID'] ?>">Edit</a>
                                    <button type="button" class="btn btn-sm btn-danger delete-post-btn"
                                        data-post-id="<?= $p['Post_ID'] ?>">Delete</button>

                                </td>
                            </tr>

                            <!-- Edit Post Modal -->
                            <div class="modal fade" id="editPostModal<?= $p['Post_ID'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5>Edit Post #<?= $p['Post_ID'] ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST" action="/NewLoginProject22/post/editpost"
                                                class="edit-post-form">
                                                <input type="hidden" name="post_id" value="<?= $p['Post_ID'] ?>">
                                                <div class="mb-2">
                                                    <label>Content</label>
                                                    <textarea name="content"
                                                        class="form-control"><?= htmlspecialchars($p['content']) ?></textarea>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-success">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No posts found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Groups Section -->
        <div id="groupsSection" style="display:none;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Groups Management</h2>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createGroupModal">
                    <i class="fas fa-plus"></i> Create Group
                </button>
            </div>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Group Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($groups)):
                        foreach ($groups as $g): ?>
                            <tr data-group-id="<?= $g['Group_ID'] ?>">
                                <td><?= $g['Group_ID'] ?></td>
                                <td><?= htmlspecialchars($g['Group_Name']) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-primary edit-group-btn"
                                        data-group-id="<?= $g['Group_ID'] ?>"
                                        data-group-name="<?= htmlspecialchars($g['Group_Name']) ?>"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editGroupModal">
                                        Edit
                                    </button>
                                    <button class="btn btn-sm btn-danger delete-group-btn"
                                        data-group-id="<?= $g['Group_ID'] ?>">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach;
                    else: ?>
                        <tr>
                            <td colspan="3" class="text-center">No groups found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- --------------------------------- Single Edit Group Modal --------------------------------- -->
        <div class="modal fade" id="editGroupModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Edit Group</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="editGroupForm">
                            <input type="hidden" name="Group_ID">
                            <div class="mb-2">
                                <label>Group Name</label>
                                <input type="text" name="group_name" class="form-control" required>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-success">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- -------------------------------------------------------------------------------------------------------------------------- -->

    <!-- -------------------------------------------------------------------------------------------------------------------------- -->
    <!-- Create User Modal -->
    <div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Create New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="createUserForm" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="controller" value="adminuser">
                        <input type="hidden" name="action" value="add">
                        <div class="mb-2">
                            <label>Full Name</label>
                            <input type="text" name="username" class="form-control" placeholder="Enter full name"
                                required>
                        </div>
                        <div class="mb-2">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email" required>
                        </div>
                        <div class="mb-2">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control" placeholder="Enter phone number">
                        </div>
                        <div class="mb-2">
                            <label>Profile Photo</label>
                            <input type="file" name="profile_picture" class="form-control" accept="image/*">
                        </div>
                        <div class="mb-2">
                            <label>Bio</label>
                            <textarea name="bio" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="mb-2">
                            <label>Role</label>
                            <select name="role" class="form-control">
                                <option value="admin">Administrator</option>
                                <option value="user" selected>User</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Create password"
                                required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success">Create User</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- -------------------------------------------------------------------------------------------------------------------------- -->

    <!-- -------------------------------------------------------------------------------------------------------------------------- -->
    <!-- Create Group Modal -->
    <div class="modal fade" id="createGroupModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Create New Group</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="createGroupForm" method="POST"
                        action="/NewLoginProject22/app/Actions/GroupActions/addGroupAction.php">
                        <input type="hidden" name="controller" value="group">
                        <input type="hidden" name="action" value="add">
                        <div class="mb-2">
                            <label>Group Name</label>
                            <input type="text" name="group_name" class="form-control" placeholder="Enter group name"
                                required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success">Create Group</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- -------------------------------------------------------------------------------------------------------------------------- -->

    <script src="/NewLoginProject22/assets/js/admin.js"></script>
</body>

</html>