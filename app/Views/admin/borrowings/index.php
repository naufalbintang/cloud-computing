<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <h2 style="margin-bottom: 2rem;">Manage Borrowings</h2>

    <?php if(session()->getFlashdata('message')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('message') ?></div>
    <?php endif; ?>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Book</th>
                    <th>Borrow Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                    <th>Fine</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($borrowings as $b): ?>
                <tr>
                    <td><?= $b['username'] ?></td>
                    <td><?= $b['book_title'] ?></td>
                    <td><?= $b['borrow_date'] ?></td>
                    <td><?= $b['return_date'] ?></td>
                    <td>
                        <span style="padding: 0.25rem 0.5rem; border-radius: 20px; font-size: 0.8rem; background: <?= $b['status'] == 'borrowed' ? '#DBEAFE; color: #1E40AF' : '#D1FAE5; color: #065F46' ?>">
                            <?= ucfirst($b['status']) ?>
                        </span>
                    </td>
                    <td>Rp <?= number_format($b['fine'], 0, ',', '.') ?></td>
                    <td>
                        <?php if($b['status'] == 'borrowed'): ?>
                        <form action="<?= base_url('/admin/borrowings/' . $b['id']) ?>" method="post">
                            <input type="hidden" name="_method" value="PUT" />
                            <button type="submit" class="btn" style="background:#10B981; color:white; padding:0.5rem 1rem; font-size:0.8rem;">Mark as Returned</button>
                        </form>
                        <?php else: ?>
                            <span style="color: var(--text-muted); font-size: 0.8rem;">Completed</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?= $this->endSection() ?>
