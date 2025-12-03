<form action="<?= BASE_URL_ADMIN . '&action=update-user' ?>" method="post">

    <!-- Hidden ID -->
    <input type="hidden" name="id" value="<?= $usere['id'] ?>">

    <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" name="username" class="form-control" id="username" 
               value="<?= $usere['username'] ?>" required>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" name="password" class="form-control" id="password" 
               value="<?= $usere['password'] ?>" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" class="form-control" id="email" 
               value="<?= $usere['email'] ?>" required>
    </div>

  <div class="mb-3">
    <label for="is_main" class="form-label">Vai trò</label>
    <select name="is_main" id="is_main" class="form-select">
        <option value="0" <?= $usere['is_main'] == 0 ? 'selected' : '' ?>>Người dùng</option>
        <option value="1" <?= $usere['is_main'] == 1 ? 'selected' : '' ?>>Quản trị viên</option>
    </select>
</div>

<div class="mb-3">
    <label for="status" class="form-label">Trạng thái</label>
    <select name="status" id="status" class="form-select">
        <option value="0" <?= $usere['status'] == 0 ? 'selected' : '' ?>>Mở</option>
        <option value="1" <?= $usere['status'] == 1 ? 'selected' : '' ?>>Khóa</option>
    </select>
</div>


    <button type="submit" class="btn btn-primary">Cập nhật</button>
    <a href="<?= BASE_URL_ADMIN . '&action=list-user' ?>" class="btn btn-danger">Trở Lại</a>
</form>
