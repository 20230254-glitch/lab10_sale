<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Quản lý bán hàng mini</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">
        <i class="bi bi-cart-check"></i> Bán Hàng Mini
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#menu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="index.php?c=products">
            <i class="bi bi-box-seam"></i> Sản phẩm
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php?c=customers">
            <i class="bi bi-people"></i> Khách hàng
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="index.php?c=orders">
            <i class="bi bi-receipt"></i> Đơn hàng
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-4">
