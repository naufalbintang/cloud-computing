<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <div class="card">
        <h2>Welcome to Admin Dashboard, <?= session()->get('username') ?>!</h2>
        <p style="margin-top: 1rem; color: var(--text-muted);">From here you can manage books, view borrowings, and more.</p>
    </div>
<?= $this->endSection() ?>
