


<div class="row">
             <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                       
                        <th>Tên</th>
                        <th>Mật Khẩu</th>
                        <th>Email</th>
                         <th>Main_is</th>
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
                <button type="button" class="btn btn-primary">Xem</button>
                <button type="button" class="btn btn-success">Sửa</button>
                <button type="button" class="btn btn-danger">Xóa</button>
            </td>
        </tr>
    <?php } ?>
</tbody>

            </table>
        </div>
