<?php

$action = $_GET['action'] ?? '/';

match($action){

  '/' => (new HomeController())->index(),


  'detali-product' => (new DetaliProductController())->show(),


  // danh sách sản phẩm

  'list-product-client' => (new ListProductController())->viewpro(),


  'login' => (new AuthController())->loginform(),
  'loginFormaccount' => (new AuthController())->loginFormaccount(),


  // đăng ký tài khoản

  'register' => (new AuthController())->registerform(),
  'registerFormaccount' => (new AuthController())->registerFormaccount(),
  'logout' => (new AuthController())->logout(),


  //  home clinet

  'home-clinet-login' => (new HomeController())->clinethome(),


};
