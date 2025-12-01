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
    <label for="is_main" class="form-label">is_main</label>
    <select name="is_main" id="is_main" class="form-select">
        <?php foreach($is_main_options as $option): ?>
            <option value="<?= $option['is_main'] ?>"
                <?= $option['is_main'] == $usere['is_main'] ? 'selected' : '' ?>>
                <?= $option['is_main'] ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>


    <button type="submit" class="btn btn-primary">Cập nhật</button>
    <a href="<?= BASE_URL_ADMIN . '&action=list-user' ?>" class="btn btn-danger">Trở Lại</a>
</form>
