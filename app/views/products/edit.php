<h3>Edit Product</h3>

<form method="post" action="index.php?c=products&a=update">
<input type="hidden" name="id" value="<?= $product['id'] ?>">

<div class="mb-3">
    <label>Name</label>
    <input name="name" class="form-control"
           value="<?= htmlspecialchars($product['name']) ?>" required>
</div>

<div class="mb-3">
    <label>SKU</label>
    <input name="sku" class="form-control"
           value="<?= htmlspecialchars($product['sku']) ?>">
</div>

<div class="mb-3">
    <label>Price</label>
    <input type="number" step="0.01" min="0"
           name="price" class="form-control"
           value="<?= $product['price'] ?>" required>
</div>

<div class="mb-3">
    <label>Stock</label>
    <input type="number" min="0"
           name="stock" class="form-control"
           value="<?= $product['stock'] ?>" required>
</div>

<button class="btn btn-primary">Update</button>
<a href="index.php?c=products" class="btn btn-secondary">Cancel</a>

</form>
