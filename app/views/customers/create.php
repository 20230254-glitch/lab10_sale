<h4 class="fw-bold mb-3">
    <i class="bi bi-person-plus"></i> Thêm khách hàng
</h4>

<div class="card shadow-sm">
<div class="card-body">

<form method="post" action="index.php?c=customers&a=store">

<div class="mb-3">
    <label class="form-label">Họ tên</label>
    <input name="full_name" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input name="email" class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Số điện thoại</label>
    <input name="phone" class="form-control">
</div>

<button class="btn btn-success">
    <i class="bi bi-check-circle"></i> Lưu
</button>
<a href="index.php?c=customers" class="btn btn-secondary">Quay lại</a>

</form>
</div>
</div>
