<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <div class="card">
        <h2>Welcome to Library, <?= session()->get('username') ?>!</h2>
        <p style="margin-top: 1rem; color: var(--text-muted);">Explore our aesthetic catalog of books and start borrowing.</p>
    </div>
<?= $this->endSection() ?>
