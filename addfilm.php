<?php
if($_POST){
    print_r($_POST);
    $file = file_get_contents('films.json');
    $films = json_decode($file);
    array_push($films, $_POST);
    $json = json_encode($films);
    file_put_contents('films.json', $json);
}
?>