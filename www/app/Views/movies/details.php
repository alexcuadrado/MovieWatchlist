<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $errors = session('errors') ?? ($errors ?? []); ?>

<div class="row g-4">
    <div class="col-md-4">
        <?php if ($movie['poster'] !== ''): ?>
            <img src="<?= esc($movie['poster']) ?>" alt="Poster <?= esc($movie['title']) ?>" class="movie-poster">
        <?php else: ?>
            <div class="movie-poster d-flex align-items-center justify-content-center text-muted">No poster</div>
        <?php endif; ?>
    </div>

    <div class="col-md-8">
        <h1 class="h3 mb-2"><?= esc($movie['title']) ?></h1>
        <p class="text-muted mb-3"><?= esc($movie['year']) ?></p>

        <dl class="row mb-4">
            <dt class="col-sm-3">Genre</dt>
            <dd class="col-sm-9"><?= esc($movie['genre']) ?></dd>

            <dt class="col-sm-3">Plot</dt>
            <dd class="col-sm-9"><?= esc($movie['plot']) ?></dd>

            <dt class="col-sm-3">Director</dt>
            <dd class="col-sm-9"><?= esc($movie['director']) ?></dd>

            <dt class="col-sm-3">Actors</dt>
            <dd class="col-sm-9"><?= esc($movie['actors']) ?></dd>
        </dl>

        <div class="d-flex gap-2 mb-2">
            <form action="<?= site_url('/favorites') ?>" method="post" class="m-0">
                <?= csrf_field() ?>

                <input type="hidden" name="api_id" value="<?= esc($movie['api_id']) ?>">
                <input type="hidden" name="redirect_to" value="<?= site_url('/movie/' . rawurlencode($movie['api_id'])) ?>">
                <button type="submit" class="btn btn-outline-primary">
                    <?= $isFavorite ? 'Remove from favorites' : 'Add to favorites' ?>
                </button>
            </form>

            <form action="<?= site_url('/shared') ?>" method="post" class="m-0">
                <?= csrf_field() ?>

                <input type="hidden" name="api_id" value="<?= esc($movie['api_id']) ?>">
                <input type="hidden" name="redirect_to" value="<?= site_url('/movie/' . rawurlencode($movie['api_id'])) ?>">
                <button type="submit" class="btn btn-outline-success">
                    <?= $isShared ? 'Remove from shared' : 'Share movie' ?>
                </button>
            </form>
        </div>
    </div>
</div>

<hr class="my-4">

<h2 class="h4">Comments</h2>

<form action="<?= site_url('/movie/' . rawurlencode($movie['api_id'])) ?>" method="post" class="mb-4" novalidate>
    <?= csrf_field() ?>

    <div class="mb-2">
        <label for="comment" class="form-label">Add comment</label>
        <textarea name="comment" id="comment" rows="4" class="form-control<?= isset($errors['comment']) ? ' is-invalid' : '' ?>"><?= esc(old('comment')) ?></textarea>
        <?php if (isset($errors['comment'])): ?>
            <div class="invalid-feedback"><?= esc($errors['comment']) ?></div>
        <?php endif; ?>
    </div>
    <button type="submit" class="btn btn-primary">Publish comment</button>
</form>

<?php if ($comments === []): ?>
    <div class="alert alert-secondary">No comments yet.</div>
<?php else: ?>
    <div class="list-group">
        <?php foreach ($comments as $comment): ?>
            <div class="list-group-item">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong><?= esc($comment['username']) ?></strong>
                    <small class="text-muted"><?= esc((string) $comment['created_at']) ?></small>
                </div>
                <p class="mb-0"><?= esc($comment['comment']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
