<?php 
define("BASE_PATH" , __DIR__  . DIRECTORY_SEPARATOR);
define("BASE_URL" , "http://localhost/finish/Session6-task/");
require_once(BASE_PATH."core/functions.php");
require_once(BASE_PATH."core/database.php");
require_once(BASE_PATH."core/session.php");
require_once(BASE_PATH."core/response.php");

$setting = getsetting("settings");

if(isset($_GET['page'])){
    $page = $_GET['page'];
    switch($page){
        case "home":
            $page_name = $setting['home_title'];
            require_once ( BASE_PATH . "controllers/home.php");
            break;
        case "about":
            $page_name = $setting['about_title'];
            require_once ( BASE_PATH . "controllers/about.php");
            break;
        case "contact":
            $page_name = $setting['contact_title'];
            require_once ( BASE_PATH . "controllers/contact.php");
            break;
        case "doctors":
            $page_name = "doctors";
            require_once ( BASE_PATH . "controllers/doctors.php");
            break;
        case "doc":
            require_once ( BASE_PATH . "controllers/doc.php");
            break;
        case "message":
            $page_name = "Contact Us";
            require_once ( BASE_PATH . "controllers/message.php");
            break;
        case "book":
            require_once ( BASE_PATH . "controllers/book.php");
            break;
        case "login":
            $page_name = "Log in Now";
            require_once ( BASE_PATH . "controllers/login.php");
            break;
        case "logout":
            require_once ( BASE_PATH . "controllers/logout.php");
            break;
        default:
             require_once ( BASE_PATH . "views/errors/404.php");
    }
}else{
    echo "404";
}

// localhost\Tasks\Session6-task\index.php?page=home