<?php 

function dd($data){
    echo"<pre>";
    var_dump($data);
    echo"</pre>";
    die;
}
function url($path){
    return BASE_URL . $path;
}

function activeLink($active_id , $id){
    if($active_id == $id){
        return "active-link";
    }
    return '';
}