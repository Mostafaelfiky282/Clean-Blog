<?php
$conn = mysqli_connect("localhost","root","","vcare");

if(!$conn){
    die("Connection Failed : " . mysqli_connect_error());
}

function getAll($table_name,$fields = "*",$limit='' , $where=''){
    global $conn;
    $sql = "SELECT $fields FROM `$table_name` $where $limit";
    $result = mysqli_query($conn,$sql);
    $rows = [];
    while($row=mysqli_fetch_assoc($result)){
        $rows[]=$row;
    }
    return $rows;
}
function joinTaple($table1,$table2,$filed1,$filed2 , $where=''){
    global $conn;
    $sql = "SELECT $table1.*,$table2.$filed2 AS maj_id,$table2.name AS maj_name
            FROm `$table1`
            INNER JOIN `$table2`
            ON  `$table1`.$filed1 = `$table2`.$filed2 
            $where
            ";
            
    $result = mysqli_query($conn,$sql);
    $rows = [];
    while($row=mysqli_fetch_assoc($result)){
        $rows[]=$row;
    }
    return $rows;
}

function getsetting($table_name){
    global $conn;
    $sql = "SELECT * FROM `$table_name` LIMIT 1";
    $result = mysqli_query($conn,$sql);
    return mysqli_fetch_assoc($result);
}
function getRow($table_name,$id){
    global $conn;
    $sql = "SELECT * FROM `$table_name` WHERE `id` = '$id' LIMIT 1";
    $result = mysqli_query($conn,$sql);
    return mysqli_fetch_assoc($result);
}
