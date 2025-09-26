<?php 
session_start();
if(isset($_GET["id"]) && is_numeric($_GET["id"])){
    $doc_id = $_GET['id'];
    $doc = getRow('doctors', $doc_id);
    $doc_title = $doc['desc'];

}else{
    echo "Not Found";
    die;
}

// $conn = mysqli_connect("localhost", "root", "", "vcare");
// if (!$conn) {
//     die("Connection Failed: " . mysqli_connect_error());
// }
// $doc_id = $_GET['id']; 

// $sql = "SELECT users.username, comments.content, comments.created_at 
//         FROM comments 
//         JOIN users ON comments.user_id = users.id 
//         WHERE comments.doc_id = '$doc_id' AND comments.status = 'active'
//         ORDER BY comments.created_at DESC";

// $result = mysqli_query($conn, $sql);
require_once BASE_PATH . "views/doc.php";