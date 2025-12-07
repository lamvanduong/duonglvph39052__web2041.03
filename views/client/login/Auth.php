<form action="<?= BASE_URL . '?action=loginFormaccount'?>" method="post">
  <?php if(!empty($error)) : ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <div class="mb-3">
    <label for="email" class="form-label">Email hoặc tên đăng nhập</label>
    <input type="text" name="email" class="form-control" id="email" aria-describedby="emailHelp" required>
  </div>
  <div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <input type="password" name="password" class="form-control" id="password" required>
  </div>
  <button type="submit" class="btn btn-primary">Đăng nhập</button>
</form>