
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TechHub</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>

<body>

<nav class="site-nav">
    <div class="nav-inner">
        <a class="brand" href="<?= base_url('/') ?>">TechHub</a>
        <div class="nav-links">
            <a href="<?= base_url('/') ?>">Home</a>
            <?php if (session()->get('isLoggedIn')): ?>
                <a href="<?= base_url('publish') ?>">Publish Article</a>
                <a href="<?= base_url('profile') ?>">Profile</a>
                <a href="<?= base_url('logout') ?>">Log Out</a>
            <?php else: ?>
                <a href="<?= base_url('login') ?>">Login</a>
                <a href="<?= base_url('register') ?>">Sign Up</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="page-container">
    <header class="page-heading">
        <h1>Welcome to Tech News</h1>
        <p>Read the latest technology news and stay up to date.</p>
    </header>

    <div class="article-grid">
        <article class="article-card">
            <img src="<?= base_url('images/technology.jpg') ?>" alt="Technology circuit board">
            <h2>Latest Technology News</h2>
            <p>
                New laptops are becoming faster and more powerful, with lighter designs, stronger processors, and better battery life. Manufacturers are improving
                AI features and cooling systems to make everyday work and gaming smoother. These upgrades are helping users get more performance from thinner and more portable devices.
            </p>
        </article>

        <article class="article-card">
            <img src="<?= base_url('images/iphone.jpg') ?>" alt="Smartphone">
            <h2>Latest iPhone News</h2>
            <p>
                New iPhones have improved cameras and battery life, giving users clearer photos and longer daily use. Apple continues to refine performance, display quality,
                and connectivity for a more seamless experience. These updates make the latest models more appealing for photography, work, and entertainment.
            </p>
        </article>
        <?php if (!empty($articles)): ?>
            <?php foreach ($articles as $article): ?>
                <article class="article-card">
                    <h2><?= esc($article['title']) ?></h2>
                    <p><?= nl2br(esc($article['content'])) ?></p>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<script src="<?= base_url('js/app.js') ?>" defer></script>
</body>
</html>
