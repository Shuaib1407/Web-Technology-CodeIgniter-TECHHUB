
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TechHub - Publish Article</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>

<body>

<main class="page-container narrow-container">
    <h1>Publish an Article</h1>
    <p class="form-links">
        <a href="<?= base_url('news') ?>">View published articles</a>
        <a href="<?= base_url('manage-articles') ?>">Manage your articles</a>
    </p>
    <?php if (session()->getFlashdata('errors')): ?>
        <?php foreach (session()->getFlashdata('errors') as $error): ?>
            <p class="notice notice-error"><?= esc($error) ?></p>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <p class="notice notice-error">
            <?= esc(session()->getFlashdata('error')) ?>
        </p>
    <?php endif; ?>

    <form action="<?= base_url('publish') ?>" method="post">

        <?= csrf_field() ?>

        <label for="title">Title</label>
        <input id="title" name="title" type="text" value="<?= esc(old('title')) ?>" required>

        <label for="content">Article</label>
        <textarea id="content" name="content" required><?= esc(old('content')) ?></textarea>
        <button type="submit">Publish</button>
    </form>
</main>
<script src="<?= base_url('js/app.js') ?>" defer></script>
</body>
</html>