<form action="<?= BASE_URL_ADMIN . '&action=update-category' ?>" method="post">

    <!-- Hidden ID -->
    <input type="hidden" name="id" value="<?= $categ['id'] ?>">

    <!-- Category cha -->
    <div class="mb-3">
        <label for="category" class="form-label">Danh mục cha</label>
        <select name="category_id" id="category" class="form-select">
            <option value="">-- Chọn danh mục --</option>

            <?php foreach($listCategory as $cat): ?>
                <option value="<?= $cat['id'] ?>"
                    <?= $cat['id'] == $categ['category_id'] ? 'selected' : '' ?>>
                    <?= $cat['name'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Tên danh mục -->
    <div class="mb-3">
        <label for="name" class="form-label">Tên danh mục</label>
        <input type="text" name="name" class="form-control" id="name" 
               value="<?= $categ['name'] ?>" required>
    </div>

    <!-- Mô tả -->
    <div class="mb-3">
        <label for="description" class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" id="description" rows="3" required>
            <?= $categ['description'] ?>
        </textarea>
    </div>

    <button type="submit" class="btn btn-primary">Cập nhật</button>
    <a href="<?= BASE_URL_ADMIN . '&action=list-category' ?>" class="btn btn-danger">Trở Lại</a>
</form>
