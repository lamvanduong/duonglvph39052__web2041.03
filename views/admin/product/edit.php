<form action="<?= BASE_URL_ADMIN . '&action=update-product' ?>" enctype="multipart/form-data" method="post">
    <!-- Chọn Category -->
    <div class="mb-3">
        <label for="category" class="form-label">Category</label>
        <select name="category_id" id="category" class="form-select" required>
            <option value="">-- Chọn danh mục --</option>
            <?php foreach($categories as $cat): ?>
               <option 
                    value="<?= $cat['id'] ?>"
                    <?= $cat['id'] == $product['category_id'] ? 'selected' : '' ?>
                >
                    <?= $cat['name'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <input type="hidden" name="id" value="<?= $product['id'] ?>">

    <!-- Tên sản phẩm -->
    <div class="mb-3">
        <label for="name" class="form-label">Tên sản phẩm</label>
        <input type="text" name="name" class="form-control" value="<?= $product['name'] ?>" id="name" required>
    </div>

    <!-- Mô tả sản phẩm -->
    <div class="mb-3">
        <label for="description" class="form-label">Mô tả</label>
              <textarea name="description" class="form-control"><?= $product['description'] ?></textarea>

    </div>

    <!-- Giá sản phẩm -->
    <div class="mb-3">
        <label for="price" class="form-label">Giá</label>
        <input type="number" name="price" class="form-control"   id="price"  value="<?= $product['price'] ?>" required >
    </div>

    <!-- Số lượng -->
    <div class="mb-3">
        <label for="quantily" class="form-label">Số lượng</label>
        <input type="number" name="quantily" class="form-control" id="quantily" value="<?=  $product['quantily']?>" required>
    </div>

    <!-- Ảnh sản phẩm -->
    <div class="mb-3">
        <label for="image" class="form-label">Ảnh sản phẩm</label>
        <img src="<?= BASE_ASSETS_UPLOADS . $product['image'] ?>" width="100">
    </div>

     <div class="mb-3">
        <label>Ảnh mới (nếu muốn đổi)</label>
        <input type="file" name="image" class="form-control">
    </div>



    <button type="submit" class="btn btn-primary">Sửa sản phẩm</button>
    <a href="<?= BASE_URL_ADMIN . '&action=list-product' ?>" class="btn btn-danger">Trở Lại</a>
</form>
