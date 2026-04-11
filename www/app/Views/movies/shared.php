<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-3">Shared movies</h1>

<?php if ($movies === []): ?>
    <div class="alert alert-secondary">No shared movies yet.</div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($movies as $movie): ?>
            <div class="col-sm-6 col-lg-4">
                <div class="card h-100">
                    <?php if ($movie['poster'] !== ''): ?>
                        <img src="<?= esc($movie['poster']) ?>" alt="Poster <?= esc($movie['title']) ?>" class="movie-card-poster card-img-top">
                    <?php else: ?>
                        <div class="movie-card-poster d-flex align-items-center justify-content-center text-muted">No poster</div>
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <h2 class="h5"><?= esc($movie['title']) ?></h2>
                        <p class="text-muted mb-2"><?= esc($movie['year']) ?></p>
                        <p class="small mb-3">Shared by: <strong><?= esc($movie['shared_by']) ?></strong></p>
                        <a href="<?= site_url('/movie/' . rawurlencode($movie['api_id'])) ?>" class="btn btn-outline-primary btn-sm mt-auto">View details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
