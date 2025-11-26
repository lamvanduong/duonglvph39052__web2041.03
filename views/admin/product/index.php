


<div class="row">
             <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ảnh</th>
                        <th>Tên</th>
                        <th>Danh mục</th>
                        <th>Mô tả</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
               <tbody>
    <?php foreach ($data as $key => $datalist) { ?>
        <tr>
            <td><?= $key + 1 ?></td>
            <td>
                <img src="../assets/uploads/products/san-pham_ao-blazer-01.webp" alt="" width="50">
            </td>
            <td><?= $datalist['name'] ?></td>
            <td><?= $datalist['cat_name'] ?></td>
            <td><?= $datalist['description'] ?></td>
            <td><?= $datalist['price'] ?></td>
            <td><?= $datalist['quantily'] ?></td>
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
