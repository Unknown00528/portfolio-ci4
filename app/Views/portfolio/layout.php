<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Team Portfolio') ?> | Our Team</title>
    <link href="<?= base_url('admin/css/styles.css') ?>" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/portfolio.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark portfolio-nav sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('/') ?>"><span class="brand-mark">T</span> TEAM<span class="text-info">PORTFOLIO</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="<?= site_url('/') ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('members') ?>">Members</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('about') ?>">About</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('contact') ?>">Contact</a></li>
            </ul>
        </div>
    </div>
</nav>

<?= $this->renderSection('content') ?>

<footer class="portfolio-footer">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
        <span>© <?= date('Y') ?> Team Portfolio. All rights reserved.</span>
        <span>Built with CodeIgniter 4 &amp; Bootstrap</span>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/portfolio.js') ?>"></script>
</body>
</html>
