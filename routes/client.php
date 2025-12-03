<?php

$action = $_GET['action'] ?? '/';

match($action){
    '/' => (new HomeController())->index(),


        'detali-product'=>(new DetaliProductController())->show(),

        'login' => (new AuthController())->loginform(),
        'loginFormaccount' => (new AuthController())->loginFormaccount(),

   
};
