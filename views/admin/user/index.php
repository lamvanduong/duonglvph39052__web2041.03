<div class="row">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Mật Khẩu</th>
                <th>Email</th>
                <th>Main_is</th>
                 <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $key => $datalistuserlist) { ?>
                <tr>
                    <td><?= $key + 1 ?></td>
                    <td><?= $datalistuserlist['username'] ?></td>
                    <td><?= $datalistuserlist['password'] ?></td>
                    <td><?= $datalistuserlist['email'] ?></td>
                    <td><?= $datalistuserlist['is_main'] ?></td>
<td>
                    <button class="btn btn-primary">   <?= $datalistuserlist['status'] == 0 ? 'Mở' : 'Khóa' ?></button>
            </td>                    <td>
                        <?php if($datalistuserlist['is_main'] != 1): ?>
                            <a href="<?= BASE_URL_ADMIN . '&action=show-user&id='.$datalistuserlist["id"] ?>" class="btn btn-primary">Xem</a>
                            <a href="<?= BASE_URL_ADMIN .'&action=edit-user&id='.$datalistuserlist["id"] ?>" class="btn btn-success">Sửa</a>
                           
                        <?php endif; ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
