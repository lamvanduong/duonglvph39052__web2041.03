


<div class="row">
             <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                       
                        <th>Tên</th>
                        <th>Danh mục</th>
                        <th>Mô tả</th>
                      
                        <th>Hành động</th>
                    </tr>
                </thead>
               <tbody>
   <?php foreach ($data as $key => $datalistcategory) { ?>
        <tr>
            <td><?= $key + 1 ?></td>
           
            <td><?= $datalistcategory['name'] ?></td>
            <td><?= $datalistcategory['description'] ?></td>
        <td><?= $datalistcategory['category_id'] ?></td>

            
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
