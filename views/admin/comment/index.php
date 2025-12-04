

<form action="">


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
             <a href="<?= BASE_URL_ADMIN . '&action=edit-comment&id='.$datalistcomment["id"]  ?>" class="btn btn-primary">Sửa</a>
            <a href="<?= BASE_URL_ADMIN .'&action=reply-comment&id='.$datalistcomment["id"] ?>" class="btn btn-success">Trả Lời</a>
            <a href="<?= BASE_URL_ADMIN .'&action=delete-comment&id='.$datalistcomment["id"] ?>" class="btn btn-danger"
            
            onclick="return confirm('Bạn có muốn xóa không')"
            >Xóa</a>

            </td>   
        </tr>
    <?php } ?>
</tbody>

            </table>
        </div>



</form>