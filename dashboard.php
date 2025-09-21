<?php session_start();
    if(!isset($_SESSION["firstname"])){
            header('location: ./register.php');
         }
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    /* * {
        margin: 0;
        padding: 0;
    } */

    .sidebar {
        width: 200px;
        height: 100%;
        position: fixed;
        background: black;
        top: 0;
        left: 0;
    }

    .sidebar a {
        display: flex;
        padding: 20px;
        color: white;
        text-decoration: none;
    }

    .sidebar a:hover {
        background-color: grey; 
    }

    .content {
        margin-left: 200px;
        padding: 20px;
        height: 100%;
    }

    .content p {
        font-size: 30px;
    }

    .mb-3 {
        margin-left: 200px;
    }
</style>
<body>
    <div class='sidebar'>
        <a href="/" style="background-color: blue;">Dashboard</a>
        <a href="./blogs/index.php">Blogs</a>
        <a href="" style="background-color: tomato;">Profile</a>
        
    </div>
    <div class="mb-3">
        <h1>Hello <?php echo $_SESSION['name']  ?></h1>
        
    </div>
    <div class='content'>
        <h1>Database Connection</h1>
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum illum mollitia sunt eius ipsa numquam nulla animi ipsum quam modi!</p>
    </div>
    <div class="mb-3">
        <button><a href="./logout.php">Logout</a></button>
    </div>
</body>
</html>