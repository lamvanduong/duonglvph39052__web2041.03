<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<?php
// Expecting $pro to be provided by controller (DetaliProductController->show)
$img = !empty($pro['image']) ? BASE_ASSETS_UPLOADS . $pro['image'] : 'https://via.placeholder.com/500';
$name = htmlspecialchars($pro['name'] ?? 'Không có tên');
$price = isset($pro['price']) ? number_format($pro['price'], 0, ',', '.') . '₫' : 'Liên hệ';
$description = nl2br(htmlspecialchars($pro['description'] ?? '')); 
$product_code = 'SP' . str_pad($pro['id'] ?? 0, 3, '0', STR_PAD_LEFT);
$view_count = $pro['view_count'] ?? 0;
?>

<div class="container py-5">

    <div class="row">
        <!-- Ảnh sản phẩm -->
        <div class="col-md-5">
            <div class="card shadow-sm">
                <img src="<?= $img ?>" class="card-img-top" alt="<?= $name ?>">
            </div>
        </div>

        <!-- Thông tin sản phẩm -->
        <div class="col-md-7">
            <h2 class="fw-bold"><?= $name ?></h2>
            <p class="text-muted"> Lượt xem: <?= $view_count ?></p>

            <h3 class="text-danger fw-bold mt-3"><?= $price ?></h3>

            <p class="mt-4"><?= $description ?></p>

            <div class="d-flex gap-3 mt-4">
                <button class="btn btn-primary btn-lg">
                    <i class="bi bi-cart-plus"></i> Thêm vào giỏ
                </button>
                <button class="btn btn-danger btn-lg">
                    <i class="bi bi-lightning"></i> Mua ngay
                </button>
            </div>
        </div>
       
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
