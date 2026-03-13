<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Library' ?> - Aesthetic Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <style>
        .navbar {
            background-color: var(--card-bg);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--primary);
            text-decoration: none;
        }
        .nav-links a {
            margin-left: 1.5rem;
            text-decoration: none;
            color: var(--text-main);
            font-weight: 500;
        }
        .nav-links a:hover {
            color: var(--primary);
        }
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }
        .card {
            background: var(--card-bg);
            border-radius: var(--radius);
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        .table th {
            font-weight: 600;
            color: var(--text-muted);
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="<?= base_url('/') ?>" class="navbar-brand">Aesthetic Library</a>
        <div class="nav-links">
            <?php if(session()->get('role') === 'admin'): ?>
                <a href="<?= base_url('/admin/dashboard') ?>">Dashboard</a>
                <a href="<?= base_url('/admin/books') ?>">Books</a>
                <a href="<?= base_url('/admin/borrowings') ?>">Borrowings</a>
            <?php else: ?>
                <a href="<?= base_url('/user/dashboard') ?>">Dashboard</a>
                <a href="<?= base_url('/user/books') ?>">Catalog</a>
                <a href="<?= base_url('/user/borrowings') ?>">My Borrowings</a>
            <?php endif; ?>
            <a href="<?= base_url('/logout') ?>" style="color: var(--danger);">Logout</a>
        </div>
    </nav>

    <div class="container">
        <?= $this->renderSection('content') ?>
    </div>
</body>
</html>
