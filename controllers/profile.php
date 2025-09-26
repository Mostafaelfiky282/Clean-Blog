<?php
session_start();
$id = $_SESSION['auth'];
$data = getRow('users',$id);
#####################################################

#####################################################
require_once BASE_PATH . "views/profile.php";