


<div class="row">
             <table class="table table-striped">
                             <a href="<?=  BASE_URL_ADMIN .'&action=create-category' ?>" class="btn btn-danger">Thêm sản danh mục</a>

                <thead>
                    <tr>
                        <th>ID</th>
                       
                        <th>Tên</th>
                      
                        <th>Mô tả</th>
                        <th>Danh mục</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
               <tbody>
   <?php foreach ($data as $key => $datalistcategory) { ?>
        <tr>
            <td><?= $key + 1 ?></td>
           
            <td><?= $datalistcategory['name'] ?></td>
            <td><?= $datalistcategory['description'] ?></td>
        <td><?= $datalistcategory['cat_name'] ?></td>

            
             </td>

          
              <td>
             <a href="<?= BASE_URL_ADMIN . '&action=show-category&id='.$datalistcategory["id"]  ?>" class="btn btn-primary">Xem</a>
            <a href="<?= BASE_URL_ADMIN .'&action=edit-category&id='.$datalistcategory["id"] ?>" class="btn btn-success">Sửa</a>
            <a href="<?= BASE_URL_ADMIN .'&action=delete-category&id='.$datalistcategory["id"] ?>" class="btn btn-danger"
            
            onclick="return confirm('Bạn có muốn xóa không')"
            >Xóa</a>

            </td>   
        </tr>
    <?php } ?>
</tbody>

            </table>
        </div>
