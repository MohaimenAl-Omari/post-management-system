<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 bg-white p-4 rounded shadow">
                <h2 class="text-center mb-4">Create an Account</h2>

                <?php if (!empty($data)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($data as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <!-- register_process.php -->
                <form action="/NewLoginProject22/auth/sginUp" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="role" value="user">

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" class="form-control"
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>

                    <!-- Username -->
                    <div class="mb-3">
                        <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" id="username" class="form-control"
                            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                    </div>

                    <!-- Phone -->
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="tel" name="phone" id="phone" class="form-control"
                            value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
                    </div>

                    <!-- Profile Photo -->
                    <div class="mb-3">
                        <label for="profile_picture" class="form-label">Profile Photo</label>
                        <input type="file" name="profile_picture" id="profile_picture" class="form-control"
                            accept="image/*">
                    </div>

                    <!-- Bio -->
                    <div class="mb-3">
                        <label for="bio" class="form-label">Bio</label>
                        <textarea name="bio" id="bio" class="form-control" rows="1"
                            required><?= htmlspecialchars($_POST['bio'] ?? '') ?></textarea>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                    </div>

                    <!-- Submit -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Sign Up</button>
                    </div>
                    <p class="mt-3 text-center">
                        Already have an account?
                        <a href="/NewLoginProject22/auth/login" class="text-decoration-none">Sign In</a>
                    </p>
                </form>
            </div>
        </div>
    </div>

</body>

</html>