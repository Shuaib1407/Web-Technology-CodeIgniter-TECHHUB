
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TechHub - Sign Up</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>

<main class="page-container narrow-container">
    <h1>Sign Up</h1>

    <?php if (session()->getFlashdata('error')): ?>
        <p class="notice notice-error"><?= esc(session()->getFlashdata('error')) ?></p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <?php foreach (session()->getFlashdata('errors') as $error): ?>
            <p class="notice notice-error"><?= esc($error) ?></p>
        <?php endforeach; ?>
    <?php endif; ?>

    <form action="<?= base_url('register') ?>" method="post">
        <?= csrf_field() ?>

        <label for="name">Name</label>
        <input id="name" name="name" type="text" value="<?= esc(old('name')) ?>" required>

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= esc(old('email')) ?>" required>

        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>

        <label for="confirm_password">Confirm Password</label>
        <input id="confirm_password" name="confirm_password" type="password" required>
        <button type="submit">Sign Up</button>
        <p>
            Already have an account?
            <a href="<?= base_url('login') ?>">Login</a>
        </p>
    </form>
</main>
<script src="<?= base_url('js/app.js') ?>" defer></script>
</body>
</html>
