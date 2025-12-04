<form action="<?= BASE_URL . '?action=registerFormaccount' ?>" method="post">
  <?php if(!empty($error)) : ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  
  <?php if(isset($_GET['success']) && $_GET['success'] == 1) : ?>
    <div class="alert alert-success">Đăng ký thành công! Vui lòng đăng nhập.</div>
  <?php endif; ?>

  <div class="mb-3">
    <label for="username" class="form-label">Tên đăng nhập</label>
    <input type="text" name="username" class="form-control" id="username" required>
  </div>

  <div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" name="email" class="form-control" id="email" required>
  </div>

  <div class="mb-3">
    <label for="password" class="form-label">Mật khẩu</label>
    <input type="password" name="password" class="form-control" id="password" required>
  </div>

  <div class="mb-3">
    <label for="confirm_password" class="form-label">Xác nhận mật khẩu</label>
    <input type="password" name="confirm_password" class="form-control" id="confirm_password" required>
  </div>

  <button type="submit" class="btn btn-primary">Đăng ký</button>
  <a href="<?= BASE_URL . '?action=login' ?>" class="btn btn-secondary">Đã có tài khoản? Đăng nhập</a>
</form>