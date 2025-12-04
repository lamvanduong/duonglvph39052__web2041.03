


<div class="row">
             <table class="table table-striped">

             <a href="<?=  BASE_URL_ADMIN .'&action=create-product' ?>" class="btn btn-danger">Thêm sản phẩm mới</a>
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
                <img src="<?= BASE_ASSETS_UPLOADS. $datalist["image"] ?>" alt="" width="50">
            </td>
            <td><?= $datalist['name'] ?></td>
            <td><?= $datalist['cat_name'] ?></td>
            <td><?= $datalist['description'] ?></td>
            <td><?= $datalist['price'] ?></td>
            <td><?= $datalist['quantily'] ?></td>
            <td>
             <a href="<?= BASE_URL_ADMIN . '&action=show-product&id='.$datalist["id"]  ?>" class="btn btn-primary">Xem</a>
            <a href="<?= BASE_URL_ADMIN .'&action=edit-prorduct&id='.$datalist["id"] ?>" class="btn btn-success">Sửa</a>
            <a href="<?= BASE_URL_ADMIN .'&action=delete-product&id='.$datalist["id"] ?>" class="btn btn-danger"
            
            onclick="return confirm('Bạn có muốn xóa không')"
            >Xóa</a>

            </td>
        </tr>
    <?php } ?>
</tbody>

            </table>
        </div>
