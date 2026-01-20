<h4 class="fw-bold mb-3">
    <i class="bi bi-receipt"></i> Chi tiết đơn hàng #<?= $order['id'] ?>
</h4>

<div class="card shadow-sm mb-3">
<div class="card-body">
<b>Khách hàng:</b> <?= htmlspecialchars($order['full_name']) ?><br>
<b>Ngày:</b> <?= $order['order_date'] ?><br>
<b>Tổng tiền:</b> <?= number_format($order['total']) ?> ₫
</div>
</div>

<div class="card shadow-sm">
<table class="table mb-0">
<thead class="table-primary">
<tr>
    <th>Sản phẩm</th>
    <th>Số lượng</th>
    <th>Đơn giá</th>
    <th>Thành tiền</th>
</tr>
</thead>

<tbody>
<?php foreach($items as $i): ?>
<tr>
    <td><?= htmlspecialchars($i['name']) ?></td>
    <td><?= $i['qty'] ?></td>
    <td><?= number_format($i['price']) ?> ₫</td>
    <td><?= number_format($i['qty'] * $i['price']) ?> ₫</td>
</tr>
<?php endforeach ?>
</tbody>
</table>
</div>

<a href="index.php?c=orders" class="btn btn-secondary mt-3">
    Quay lại
</a>
