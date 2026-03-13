<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <h2 style="margin-bottom: 2rem;">Manage Users</h2>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Registered At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                <tr>
                    <td><?= $user['username'] ?></td>
                    <td>
                        <span style="padding: 0.25rem 0.5rem; border-radius: 20px; font-size: 0.8rem; background: <?= $user['role'] == 'admin' ? '#FEE2E2; color: #991B1B' : '#E0E7FF; color: #3730A3' ?>">
                            <?= ucfirst($user['role']) ?>
                        </span>
                    </td>
                    <td><?= $user['created_at'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?= $this->endSection() ?>
