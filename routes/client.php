<?php

$action = $_GET['action'] ?? '/';

match($action){
    '/' => (new HomeController())->index(),
    'login' => (new AuthController())->loginform(),
    'loginFormaccount' => (new AuthController())->loginFormaccount(),

   
};
