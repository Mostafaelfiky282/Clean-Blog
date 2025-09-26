<?php 

function setSession($key , $value){
    $_SESSION[$key] = $value;
}
function getSession($key){
    return $_SESSION[$key] ?? NULL;
}
function deleteSession($key){
    unset($_SESSION[$key]);
}
function flashSession($key){
    $flash_message = getSession($key);
    deleteSession($key);
    return $flash_message;
}
