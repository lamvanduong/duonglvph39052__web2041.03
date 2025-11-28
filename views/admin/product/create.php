<form action="<?= BASE_URL_ADMIN . '&action=store-product' ?>" enctype="multipart/form-data" method="post">
    <!-- Chọn Category -->
    <div class="mb-3">
        <label for="category" class="form-label">Category</label>
        <select name="category_id" id="category" class="form-select" required>
            <option value="">-- Chọn danh mục --</option>
            <?php foreach($categories as $category): ?>
                <option value="<?= $category['id'] ?>"><?= $category['name'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Tên sản phẩm -->
    <div class="mb-3">
        <label for="name" class="form-label">Tên sản phẩm</label>
        <input type="text" name="name" class="form-control" id="name" required>
    </div>

    <!-- Mô tả sản phẩm -->
    <div class="mb-3">
        <label for="description" class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" id="description" rows="3" required></textarea>
    </div>

    <!-- Giá sản phẩm -->
    <div class="mb-3">
        <label for="price" class="form-label">Giá</label>
        <input type="number" name="price" class="form-control" id="price" required>
    </div>

    <!-- Số lượng -->
    <div class="mb-3">
        <label for="quantily" class="form-label">Số lượng</label>
        <input type="number" name="quantily" class="form-control" id="quantily" required>
    </div>

    <!-- Ảnh sản phẩm -->
    <div class="mb-3">
        <label for="image" class="form-label">Ảnh sản phẩm</label>
        <input type="file" name="image" class="form-control" id="image" accept="image/*">
    </div>

    <button type="submit" class="btn btn-primary">Thêm sản phẩm</button>
    <a href="<?= BASE_URL_ADMIN . '&action=list-product' ?>" class="btn btn-danger">Trở Lại</a>
</form>
