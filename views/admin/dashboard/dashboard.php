<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }
        .card {
            border-radius: 12px;
        }
    </style>
</head>
<body>

    <!-- Header -->
   
    <div class="container">
        <!-- Row thống kê -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card text-bg-primary p-3">
                    <h5>Người dùng</h5>
                     <h2><?= count($datadasboaduser) ?></h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-bg-success p-3">
                    <h5>Đơn hàng</h5>
                    <h2>580</h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-bg-warning p-3">
                    <h5>Sản phẩm</h5>
                    <h2><?= count($datadasboad) ?></h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-bg-danger p-3">
                    <h5>Bình luận</h5>
                  <h2><?= count($datadasboadusercomment) ?></h2>
                </div>
            </div>
        </div>

        <!-- Biểu đồ (placeholder) -->
        <div class="card p-4">
            <h5 class="mb-3">Biểu đồ doanh thu</h5>
            <div style="width:100%; height:300px; background:#e9ecef; border-radius:8px; display:flex; align-items:center; justify-content:center;">
                <span class="text-muted">Biểu đồ sẽ hiển thị ở đây</span>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
