<form action="<?= BASE_URL_ADMIN . '&action=update-comment' ?>" method="post">
    <input type="hidden" name="id" value="<?= $bl['id'] ?>">

    <div class="mb-3">
        <label for="status" class="form-label">Trạng thái bình luận</label>
        <select name="status" id="status" class="form-select">
            <?php
            $statusOptions = [1 => 'Mở', 0 => 'Khóa'];
            foreach ($statusOptions as $key => $label): ?>
                <option value="<?= $key ?>" <?= $key == $bl['status'] ? 'selected' : '' ?>>
                    <?= $label ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Sửa bình luận</button>
    <a href="<?= BASE_URL_ADMIN . '&action=list-comment' ?>" class="btn btn-danger">Trở Lại</a>
</form>
