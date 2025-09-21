<?php 
    include '../dbconnection.php';

    $id = $_GET['id'];

    $sql = "DELETE FROM blogs WHERE id='$id'";
    $result = $conn->query($sql);

    if ($result === TRUE) {
        header('location: ./index.php');
    } else {
        echo 'Something went wrong.';
     }

?>