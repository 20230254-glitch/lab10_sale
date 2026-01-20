<h3>Edit Customer</h3>

<form method="post" action="index.php?c=customers&a=update">
<input type="hidden" name="id" value="<?= $customer['id'] ?>">

<div class="mb-3">
    <label class="form-label">Full name</label>
    <input name="full_name" class="form-control"
           value="<?= htmlspecialchars($customer['full_name']) ?>" required>
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input name="email" class="form-control"
           value="<?= htmlspecialchars($customer['email']) ?>">
</div>

<div class="mb-3">
    <label class="form-label">Phone</label>
    <input name="phone" class="form-control"
           value="<?= htmlspecialchars($customer['phone']) ?>">
</div>

<button class="btn btn-primary">Update</button>
<a href="index.php?c=customers" class="btn btn-secondary">Cancel</a>

</form>
