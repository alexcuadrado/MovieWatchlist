<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="p-4 p-md-5 mb-4 bg-white border rounded-3">
    <?php if ($isAuthenticated && $username !== null): ?>
        <h1 class="display-6 mb-2">Hello <?= esc($username) ?>!</h1>
    <?php else: ?>
        <h1 class="display-6 mb-2">Hello stranger!</h1>
    <?php endif; ?>

    <p class="lead mb-0">Discover movies, save your favorites, comment on details pages, and see what others are sharing.</p>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h5">Search Movies</h2>
                <p class="mb-0">Find movies using a public movie API and inspect detailed information.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h5">Build Favorites</h2>
                <p class="mb-0">Create your personal watchlist and revisit it from the Favorites page.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h2 class="h5">Share Picks</h2>
                <p class="mb-0">Share movies with other users and explore community recommendations.</p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
