<?php 
//index.php

include_once( __DIR__ . '/config/config.php');

include_once(BASE_PATH . 'view/header/header.php'); 

if ( isset($_SESSION['usuario']) ){
    if ($_SESSION['rol'] == 1) 
        include_once(BASE_PATH . 'view/admin/dashboard.php'); // Vista de administrador
    else
        header("Location: " . BASE_URL . "view/user/dashboard.php");
}else {
    
    header("Location: " . BASE_URL . "view/login/login.php");
    exit(); 
    //include_once(BASE_PATH . 'view/user/dashboard.php'); // Vista de usuario
}


?>
