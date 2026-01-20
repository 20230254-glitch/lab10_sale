<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold">
        <i class="bi bi-box-seam"></i> Danh sách sản phẩm
    </h4>
    <a href="index.php?c=products&a=create" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Thêm sản phẩm
    </a>
</div>

<form class="row g-2 mb-3">
    <div class="col-md-4">
        <input name="search"
               value="<?= htmlspecialchars($search ?? '') ?>"
               class="form-control"
               placeholder="Tìm theo tên hoặc mã SKU">
    </div>
    <div class="col-auto">
        <button class="btn btn-primary">
            <i class="bi bi-search"></i> Tìm
        </button>
    </div>
</form>

<div class="card shadow-sm">
<table class="table table-hover mb-0">
<thead class="table-primary">
<tr>
    <th>Tên sản phẩm</th>
    <th>SKU</th>
    <th>Giá</th>
    <th>Tồn kho</th>
    <th width="160">Thao tác</th>
</tr>
</thead>

<tbody>
<?php foreach($products as $p): ?>
<tr>
    <td><?= htmlspecialchars($p['name']) ?></td>
    <td><?= htmlspecialchars($p['sku']) ?></td>
    <td><?= number_format($p['price']) ?> ₫</td>
    <td><?= $p['stock'] ?></td>
    <td>
        <a class="btn btn-sm btn-warning"
           href="index.php?c=products&a=edit&id=<?= $p['id'] ?>">
           <i class="bi bi-pencil"></i> Sửa
        </a>
        <form method="post"
              action="index.php?c=products&a=delete"
              class="d-inline">
            <input type="hidden" name="id" value="<?= $p['id'] ?>">
            <button class="btn btn-sm btn-danger"
                    onclick="return confirm('Xóa sản phẩm này?')">
                <i class="bi bi-trash"></i> Xóa
            </button>
        </form>
    </td>
</tr>
<?php endforeach ?>
</tbody>
</table>
</div>
