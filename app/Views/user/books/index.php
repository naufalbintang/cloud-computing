<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <h2 style="margin-bottom: 2rem;">Book Catalog</h2>

    <?php if(session()->getFlashdata('message')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('message') ?></div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1.5rem;">
        <?php foreach($books as $book): ?>
            <div class="card" style="margin-bottom: 0;">
                <img src="<?= $book['cover_image'] ? $book['cover_image'] : 'https://images.pexels.com/photos/256417/pexels-photo-256417.jpeg' ?>" alt="Cover" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; margin-bottom: 1rem;">
                <h3 style="font-size: 1.1rem; margin-bottom: 0.5rem;"><?= $book['title'] ?></h3>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">By <?= $book['author'] ?> - <?= $book['year'] ?></p>
                
                <form action="<?= base_url('/user/borrowings/store') ?>" method="post">
                    <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                    <button type="submit" class="btn btn-primary" style="padding: 0.5rem; font-size: 0.9rem;">Borrow Book</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
<?= $this->endSection() ?>
