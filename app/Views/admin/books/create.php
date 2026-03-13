<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
    <h2>Add New Book</h2>
    <div class="card" style="margin-top: 1.5rem;">
        <form action="<?= base_url('/admin/books') ?>" method="post">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Author</label>
                <input type="text" name="author" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Publisher</label>
                <input type="text" name="publisher" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Year</label>
                <input type="number" name="year" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Cover Image URL (Pexels)</label>
                <input type="url" name="cover_image" class="form-control" placeholder="https://images.pexels.com/...">
            </div>
            <button type="submit" class="btn btn-primary">Save Book</button>
        </form>
    </div>
<?= $this->endSection() ?>
