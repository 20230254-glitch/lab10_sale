<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold">
        <i class="bi bi-receipt"></i> Danh sách đơn hàng
    </h4>
    <a href="index.php?c=orders&a=create" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Tạo đơn hàng
    </a>
</div>

<div class="card shadow-sm">
<table class="table table-hover mb-0">
<thead class="table-primary">
<tr>
    <th>Mã đơn</th>
    <th>Khách hàng</th>
    <th>Ngày</th>
    <th>Tổng tiền</th>
    <th></th>
</tr>
</thead>

<tbody>
<?php foreach($orders as $o): ?>
<tr>
    <td>#<?= $o['id'] ?></td>
    <td><?= htmlspecialchars($o['full_name']) ?></td>
    <td><?= $o['order_date'] ?></td>
    <td><?= number_format($o['total']) ?> ₫</td>
    <td>
        <a class="btn btn-sm btn-info"
           href="index.php?c=orders&a=show&id=<?= $o['id'] ?>">
           <i class="bi bi-eye"></i> Xem
        </a>
    </td>
</tr>
<?php endforeach ?>
</tbody>
</table>
</div>
