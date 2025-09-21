<?php 
     $servername = 'localhost';
     $dbname = 'Day12';
     $username = 'root';
     $password = '';
     
     
     try {
        $conn = new mysqli($servername, $username, $password, $dbname);
        echo 'Connected successfully!';
    } catch (Exception $e) {
        echo 'Connection failed!';
    }
?>