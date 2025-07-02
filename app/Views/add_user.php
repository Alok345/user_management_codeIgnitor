<?= view('templates/header') ?>

<h3>Add New User</h3>

<form action="<?= site_url('users/store') ?>" method="post">
    <div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input type="text" class="form-control" name="name" id="name" value="<?= old('name') ?>">
    <?php if (isset($validation) && $validation->hasError('name')): ?>
        <div class="text-danger"><?= $validation->getError('name') ?></div>
    <?php endif; ?>
</div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" id="email" value="<?= set_value('email') ?>">
        <?php if (isset($validation) && $validation->hasError('email')): ?>
            <div class="text-danger"><?= $validation->getError('email') ?></div>
        <?php endif; ?>
    </div>
    <div class="mb-3">
        <label for="phone" class="form-label">Phone</label>
        <input type="text" class="form-control" name="phone" id="phone" value="<?= set_value('phone') ?>">
        <?php if (isset($validation) && $validation->hasError('phone')): ?>
            <div class="text-danger"><?= $validation->getError('phone') ?></div>
        <?php endif; ?>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
    <a href="<?= site_url('users') ?>" class="btn btn-secondary">Cancel</a>
</form>

<?= view('templates/footer') ?>