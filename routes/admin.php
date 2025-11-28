<?php
// Kiểm tra login có quyền vào trang admin không
// TODO
$action = $_GET['action'] ?? '/';

match ($action) {
    '/' => (new ProductController)->home(),
    // ql sản phẩm
    'list-product' => (new ProductController)->index(),
    'delete-product' => (new ProductController)->delete(),
    'create-product' => (new ProductController)->create(),
    'store-product' => (new ProductController)->store(),
    'show-product' => (new ProductController)->show(),
    'edit-prorduct' => (new ProductController)->edit(),
    'update-product' => (new ProductController)->update(),

    // ql bình luận
    'list-comment' => (new CommentController)->usercomment(),
    'delete-comment' => (new CommentController)->delete(),
    'create-comment' => (new CommentController)->create(),
    'store-comment' => (new CommentController)->store(),
    'show-comment' => (new CommentController)->show(),
    'edit-comment' => (new CommentController)->edit(),
    'update-comment' => (new CommentController)->update(),
    // ql danh mục

    'list-category' => (new CateogoryController)->categorylist(),
    'delete-category' => (new CateogoryController)->delete(),
    'create-category' => (new CateogoryController)->create(),
    'store-category' => (new CateogoryController)->store(),
    'show-category' => (new CateogoryController)->show(),
    'edit-category' => (new CateogoryController)->edit(),
    'update-category' => (new CateogoryController)->update(),
    // ql đơn hàng

    // ql user 
    'list-user' => (new UserController())->userlist(),
    'delete-user' =>(new UserController())->delete(),
    'create-user' =>(new UserController())->create(),
    'store-user' =>(new UserController())->store(),
    'show-user' =>(new UserController())->show(),
    'edit-user' =>(new UserController())->edit(),
    'update-user' =>(new UserController())->update(),

};