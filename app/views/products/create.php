<h4 class="fw-bold mb-3">
    <i class="bi bi-plus-circle"></i> Thêm sản phẩm
</h4>

<div class="card shadow-sm">
<div class="card-body">

<form method="post" action="index.php?c=products&a=store">

<div class="mb-3">
    <label class="form-label">Tên sản phẩm</label>
    <input name="name" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Mã SKU</label>
    <input name="sku" class="form-control">
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Giá bán</label>
        <input type="number" step="0.01" min="0"
               name="price" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Tồn kho</label>
        <input type="number" min="0"
               name="stock" class="form-control" required>
    </div>
</div>

<button class="btn btn-success">
    <i class="bi bi-check-circle"></i> Lưu
</button>
<a href="index.php?c=products" class="btn btn-secondary">Quay lại</a>

</form>
</div>
</div>
