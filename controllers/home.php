<?php 
session_start();
$doctors = joinTaple('doctors','majors','major_id',"id"); 
require_once BASE_PATH . "views/index.php";