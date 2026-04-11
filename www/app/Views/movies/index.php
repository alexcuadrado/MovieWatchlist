<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-3">Movies search</h1>

<form action="<?= site_url('/movies') ?>" method="get" class="row g-2 mb-4">
    <div class="col-sm-9 col-md-10">
        <input type="text" name="q" class="form-control" placeholder="Search by movie title" value="<?= esc($query) ?>">
    </div>
    <div class="col-sm-3 col-md-2 d-grid">
        <button type="submit" class="btn btn-primary">Search</button>
    </div>
</form>

<?php if ($query === ''): ?>
    <div class="alert alert-secondary">Type a title to search movies.</div>
<?php elseif ($movies === []): ?>
    <div class="alert alert-warning">No movies were found for your query.</div>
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
                        <p class="small text-secondary flex-grow-1"><?= esc($movie['introduction']) ?></p>
                        <a href="<?= site_url('/movie/' . rawurlencode($movie['api_id'])) ?>" class="btn btn-outline-primary btn-sm">View details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
