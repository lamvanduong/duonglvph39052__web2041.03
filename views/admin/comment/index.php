


<div class="row">
             <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        
                        <th>Tên</th>
                      
                        <th>Sản phẩm</th>
                                <th>Bình luận</th>
                         <th>Trạng thái</th>
                        <th>Hành động</th>

                    </tr>
                </thead>
               <tbody>
    <?php foreach ($data as $key => $datalistcomment) { ?>
        <tr>
            <td><?= $key + 1 ?></td>
            
         <td><?= $datalistcomment['user_name'] ?></td>
<td><?= $datalistcomment['product_name'] ?></td>

            <td><?= $datalistcomment['content'] ?></td>
                <td>
                    <button class="btn btn-primary">   <?= $datalistcomment['status'] == 1 ? 'Mở' : 'Khóa' ?></button>
            </td>

          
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
