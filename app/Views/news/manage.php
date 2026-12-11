
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Articles</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>

<body>

<main class="page-container">
    <h2>Manage Your Articles</h2>
    <p class="form-links">
        <a href="<?= base_url('publish') ?>">Publish Article</a>
        <a href="<?= base_url('/') ?>">Home</a>
    </p>

    <?php if (!empty($articles)): ?>
        <?php foreach ($articles as $article): ?>
            <section class="form-card">
                <form method="post" action="<?= base_url('news/update/' . $article['id']) ?>">
                <?= csrf_field() ?>
                    <label for="title-<?= esc($article['id']) ?>">Title</label>
                    <input id="title-<?= esc($article['id']) ?>" type="text" name="title" value="<?= esc($article['title']) ?>" required>
                    <label for="content-<?= esc($article['id']) ?>">Article</label>
                    <textarea id="content-<?= esc($article['id']) ?>" name="content" required><?= esc($article['content']) ?></textarea>
                    <button type="submit">Update</button>
                </form>
                <div class="article-actions">
                    <form method="post" action="<?= base_url('news/delete/' . $article['id']) ?>" data-confirm="Delete this article?">
                        <?= csrf_field() ?>
                        <button class="button-secondary" type="submit">Delete</button>
                    </form>
                </div>
            </section>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="empty-message">No articles published yet.</p>
    <?php endif; ?>
</main>
<script src="<?= base_url('js/app.js') ?>" defer></script>
</body>
</html>
