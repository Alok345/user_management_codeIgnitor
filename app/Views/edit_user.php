<?= view('templates/header') ?>

<h3>Edit User</h3>

<form action="<?= site_url('users/update') ?>" method="post">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" class="form-control" name="name" id="name" value="<?= $user['name'] ?>">
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" id="email" value="<?= $user['email'] ?>">
    </div>
    <div class="mb-3">
        <label for="phone" class="form-label">Phone</label>
        <input type="text" class="form-control" name="phone" id="phone" value="<?= $user['phone'] ?>">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="<?= site_url('users') ?>" class="btn btn-secondary">Cancel</a>
</form>

<?= view('templates/footer') ?>