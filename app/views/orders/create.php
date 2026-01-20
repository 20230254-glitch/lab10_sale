<h4 class="fw-bold mb-3">
    <i class="bi bi-cart-plus"></i> Tạo đơn hàng
</h4>

<form method="post" action="index.php?c=orders&a=store">

<div class="card shadow-sm mb-3">
<div class="card-body">

<label class="form-label">Khách hàng</label>
<select name="customer_id" class="form-select" required>
    <?php foreach($customers as $c): ?>
        <option value="<?= $c['id'] ?>">
            <?= htmlspecialchars($c['full_name']) ?>
        </option>
    <?php endforeach ?>
</select>

</div>
</div>

<div class="card shadow-sm">
<table class="table mb-0">
<thead class="table-secondary">
<tr>
    <th>Sản phẩm</th>
    <th>Giá</th>
    <th>Tồn kho</th>
    <th width="120">Số lượng</th>
</tr>
</thead>

<tbody>
<?php foreach($products as $p): ?>
<tr>
    <td><?= htmlspecialchars($p['name']) ?></td>
    <td><?= number_format($p['price']) ?> ₫</td>
    <td><?= $p['stock'] ?></td>
    <td>
        <input type="number"
               min="0"
               max="<?= $p['stock'] ?>"
               name="items[<?= $p['id'] ?>]"
               class="form-control">
    </td>
</tr>
<?php endforeach ?>
</tbody>
</table>
</div>

<button class="btn btn-primary mt-3">
    <i class="bi bi-check-circle"></i> Tạo đơn
</button>
<a href="index.php?c=orders" class="btn btn-secondary mt-3">Hủy</a>

</form>
