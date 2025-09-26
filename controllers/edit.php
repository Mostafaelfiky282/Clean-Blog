<?php 
session_start();
$id = $_GET['id'];
$post = getRow('posts',$id);
require_once BASE_PATH . "views/edit.php";