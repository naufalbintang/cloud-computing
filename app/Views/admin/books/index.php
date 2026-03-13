<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>Manage Books</h2>
        <a href="<?= base_url('/admin/books/new') ?>" class="btn btn-primary" style="width: auto;">+ Add Book</a>
    </div>

    <?php if(session()->getFlashdata('message')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('message') ?></div>
    <?php endif; ?>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Year</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($books as $book): ?>
                <tr>
                    <td>
                        <?php if($book['cover_image']): ?>
                            <img src="<?= $book['cover_image'] ?>" alt="Cover" style="height: 60px; border-radius: 4px;">
                        <?php else: ?>
                            <span style="color: var(--text-muted);">No Cover</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $book['title'] ?></td>
                    <td><?= $book['author'] ?></td>
                    <td><?= $book['year'] ?></td>
                    <td>
                        <span style="padding: 0.25rem 0.5rem; border-radius: 20px; font-size: 0.8rem; background: <?= $book['status'] == 'available' ? '#D1FAE5; color: #065F46' : '#FEF3C7; color: #92400E' ?>">
                            <?= ucfirst($book['status']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?= $this->endSection() ?>
