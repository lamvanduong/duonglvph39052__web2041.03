<form action="<?= BASE_URL_ADMIN . '&action=store-category' ?>" enctype="multipart/form-data" method="post">
    <!-- Chọn Category -->
    <div class="mb-3">
        <label for="category" class="form-label">category_id</label>
        <select name="category_id" id="category" class="form-select" >
    <option value="">-- Chọn danh mục --</option>
    <?php foreach($categories as $categ): ?>
        <option value="<?= $categ['id'] ?>"><?= $categ['name'] ?></option>
    <?php endforeach; ?>
</select>

    </div>

    <!-- Tên sản phẩm -->
    <div class="mb-3">
        <label for="name" class="form-label">Tên danh mục</label>
        <input type="text" name="name" class="form-control" id="name" required>
    </div>

    <!-- Mô tả sản phẩm -->
    <div class="mb-3">
        <label for="description" class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" id="description" rows="3" required></textarea>
    </div>

  

    
    <button type="submit" class="btn btn-primary">Thêm sản phẩm</button>
    <a href="<?= BASE_URL_ADMIN . '&action=list-product' ?>" class="btn btn-danger">Trở Lại</a>
</form>
