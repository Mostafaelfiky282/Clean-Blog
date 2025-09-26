<?php 
$majorid = 0;
if(isset($_GET["major"]) && is_numeric($_GET["major"])){
    $majid = $_GET["major"];
    $doctors = joinTaple('doctors','majors','major_id',"id","WHERE `major_id` = '$majid'");  
    $active_id = $majid;
}else{
    $doctors = joinTaple('doctors','majors','major_id',"id");   
}

$majors = getAll('majors');
require_once BASE_PATH . "views/doctors.php";