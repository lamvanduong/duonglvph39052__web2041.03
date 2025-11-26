<?php
// Kiểm tra login có quyền vào trang admin không
// TODO
$action = $_GET['action'] ?? '/';

match ($action) {
    '/' => (new ProductController)->home(),
    // ql sản phẩm
    'list-product' => (new ProductController)->index(),
    'delete-product' => '',
    'create-product' => '',
    'store-product' => '',
    'show-product' => '',
    'edit-prorduct' => '',
    'update-product' => '',

    // ql bình luận
    'list-comment' => (new CommentController)->usercomment(),
    'delete-comment' => '',
    'create-comment' => '',
    'store-comment' => '',
    'show-comment' => '',
    'edit-comment' => '',
    'update-comment' => '',
    // ql danh mục

    'list-category' => (new CateogoryController)->categorylist(),
    'delete-category' => '',
    'create-category' => '',
    'store-category' => '',
    'show-category' => '',
    'edit-category' => '',
    'update-category' => '',
    // ql đơn hàng

    // ql user
    'list-user' => (new UserController())->userlist(),
    'delete-user' => '',
    'create-user' => '',
    'store-user' => '',
    'show-user' => '',
    'edit-user' => '',
    'update-user' => '',

};