<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold">
        <i class="bi bi-people"></i> Danh sách khách hàng
    </h4>
    <a href="index.php?c=customers&a=create" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Thêm khách hàng
    </a>
</div>

<div class="card shadow-sm">
<table class="table table-hover mb-0">
<thead class="table-primary">
<tr>
    <th>Họ tên</th>
    <th>Email</th>
    <th>Số điện thoại</th>
</tr>
</thead>

<tbody>
<?php foreach($customers as $c): ?>
<tr>
    <td><?= htmlspecialchars($c['full_name']) ?></td>
    <td><?= htmlspecialchars($c['email']) ?></td>
    <td><?= htmlspecialchars($c['phone']) ?></td>
</tr>
<?php endforeach ?>
</tbody>
</table>
</div>
