<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Profile - TechHub</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>

<nav class="site-nav">
    <div class="nav-inner">
        <a class="brand" href="<?= base_url('/') ?>">TechHub</a>
        <div class="nav-links">
            <a href="<?= base_url('/') ?>">Home</a>
            <a href="<?= base_url('publish') ?>">Publish Article</a>
            <a href="<?= base_url('profile') ?>">Profile</a>
            <a href="<?= base_url('logout') ?>">Log Out</a>
        </div>
    </div>
</nav>

<main class="page-container narrow-container">
    <h1>My Profile</h1>

    <?php if (session()->getFlashdata('success')): ?>
        <p class="notice notice-success"><?= esc(session()->getFlashdata('success')) ?></p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <p class="notice notice-error"><?= esc(session()->getFlashdata('error')) ?></p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <?php foreach (session()->getFlashdata('errors') as $error): ?>
            <p class="notice notice-error"><?= esc($error) ?></p>
        <?php endforeach; ?>
    <?php endif; ?>

    <form class="form-card" method="post" action="<?= base_url('profile') ?>">
        <?= csrf_field() ?>

        <label for="name">Name</label>
        <input id="name" type="text" name="name" value="<?= esc(old('name', $user['name'])) ?>" required>

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="<?= esc(old('email', $user['email'])) ?>" required>
        <button type="submit">Update Profile</button>
    </form>
</main>
<script src="<?= base_url('js/app.js') ?>" defer></script>
</body>
</html>