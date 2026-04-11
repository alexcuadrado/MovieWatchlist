<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MovieWatchlist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f6f8fb;
        }

        .movie-poster {
            width: 100%;
            max-height: 420px;
            object-fit: cover;
            border-radius: 0.5rem;
            background: #e9ecef;
        }

        .movie-card-poster {
            width: 100%;
            height: 360px;
            object-fit: cover;
            background: #e9ecef;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="<?= site_url('/') ?>">MovieWatchlist</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('/') ?>">Home</a>
                </li>
                <?php if (session()->get('user_id') !== null): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('/movies') ?>">Movies</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('/favorites') ?>">Favorites</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('/shared') ?>">Shared</a>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex gap-2">
                <?php if (session()->get('user_id') !== null): ?>
                    <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('/sign-out') ?>">Sign out</a>
                <?php else: ?>
                    <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('/sign-in') ?>">Sign in</a>
                    <a class="btn btn-primary btn-sm" href="<?= site_url('/sign-up') ?>">Sign up</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success" role="alert">
            <?= esc((string) session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger" role="alert">
            <?= esc((string) session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('auth_error')): ?>
        <div class="alert alert-danger" role="alert">
            <?= esc((string) session()->getFlashdata('auth_error')) ?>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
