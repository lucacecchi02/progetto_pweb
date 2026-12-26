<?php
session_start();
$response = array();

if(isset($_SESSION['username'])){
    $response['loggato'] = true;
    $response['username'] = $_SESSION['username'];
} else {
    $response['loggato'] = false;
}

echo json_encode($response);
?>
