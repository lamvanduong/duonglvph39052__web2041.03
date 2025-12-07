<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<?php

$img = !empty($pro['image']) ? BASE_ASSETS_UPLOADS . $pro['image'] : 'https://via.placeholder.com/500';
$name = $pro['name'] ?? '';
$price = isset($pro['price']) ? number_format($pro['price'], 0, ',', '.') . '₫' : 'Liên hệ';
$description = $pro['description'] ?? '';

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


<div class="container mb-5">
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="fw-bold mb-0">Bình luận</h5>
        </div>

        <div class="card-body">

        
      
            <div class="d-flex mb-3 border-bottom pb-2 flex-column">
                <?php if(!empty($comments)) : ?>
                    <?php foreach($comments as $procomment) : ?>
                        <div class="mb-2">
                            <strong><?= $procomment['user_name'] ?? $procomment['user_id']  ?></strong>
                            <p class="mb-1 small"><?= $procomment['content'] ?></p>
                        </div>
                    <?php endforeach ;?>
                <?php else: ?>
                    <p class="text-muted">Chưa có bình luận nào.</p>
                <?php endif; ?>
            </div>

            

          
            <?php if(!isset($_SESSION['user_id'])): ?>
                <div class="alert alert-warning mt-3">
                    Bạn cần <a href="<?= BASE_URL . '?action=login' ?>" class="fw-bold">đăng nhập</a> để bình luận.
                </div>
            <?php else: ?>
                <form class="mt-3" id="commentForm">
                    <div class="mb-3">
                        <textarea 
                            class="form-control" 
                            rows="3" 
                            placeholder="Nhập bình luận của bạn..."
                            required
                        ></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Gửi bình luận
                    </button>
                </form>
            <?php endif; ?>

        </div>
    </div>
</div>




</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
