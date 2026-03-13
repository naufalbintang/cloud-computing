<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <h2 style="margin-bottom: 2rem;">My Borrowings</h2>

    <?php if(session()->getFlashdata('message')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('message') ?></div>
    <?php endif; ?>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Book</th>
                    <th>Borrow Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($borrowings as $b): ?>
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <img src="<?= $b['cover_image'] ? $b['cover_image'] : 'https://images.pexels.com/photos/256417/pexels-photo-256417.jpeg' ?>" alt="Cover" style="height: 50px; border-radius: 4px;">
                            <span><?= $b['title'] ?></span>
                        </div>
                    </td>
                    <td><?= $b['borrow_date'] ?></td>
                    <td><?= $b['return_date'] ?></td>
                    <td>
                        <span style="padding: 0.25rem 0.5rem; border-radius: 20px; font-size: 0.8rem; background: <?= $b['status'] == 'borrowed' ? '#DBEAFE; color: #1E40AF' : '#D1FAE5; color: #065F46' ?>">
                            <?= ucfirst($b['status']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?= $this->endSection() ?>
